<?php

namespace App\Http\Controllers;

use App\Models\EquipmentItem;
use App\Models\RentalRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RentalRequestController extends Controller
{
    public function store(Request $request, EquipmentItem $equipmentItem): RedirectResponse
    {
        $validated = $request->validate([
            'request_type' => ['required', Rule::in(['rental', 'purchase'])],
            'rent_starts_at' => ['nullable', 'date', 'required_if:request_type,rental'],
            'rent_ends_at' => ['nullable', 'date', 'required_if:request_type,rental', 'after:rent_starts_at'],
            'needs_installation' => ['nullable', 'boolean'],
            'installation_address' => [
                'nullable',
                'string',
                'max:255',
                'required_if:needs_installation,1',
            ],
        ], [
            'rent_starts_at.required_if' => 'Оберіть дату та час початку оренди.',
            'rent_ends_at.required_if' => 'Оберіть дату та час завершення оренди.',
            'rent_ends_at.after' => 'Час завершення оренди має бути пізніше за час початку.',
            'installation_address.required_if' => 'Вкажіть адресу, куди потрібно виконати встановлення.',
        ]);

        $user = $request->user();
        $requestType = $validated['request_type'];
        $needsInstallation = $request->boolean('needs_installation');
        $installationAddress = $needsInstallation ? trim((string) ($validated['installation_address'] ?? '')) : null;

        $rentStartsAt = null;
        $rentEndsAt = null;

        if ($requestType === 'rental') {
            $rentStartsAt = Carbon::parse($validated['rent_starts_at']);
            $rentEndsAt = Carbon::parse($validated['rent_ends_at']);

            if ($rentStartsAt->lte(now())) {
                return back()->withInput()->with('error', 'Час початку оренди не може бути в минулому.');
            }

            if ($rentStartsAt->lt($equipmentItem->starts_at) || $rentEndsAt->gt($equipmentItem->ends_at)) {
                return back()->withInput()->with(
                    'error',
                    'Обраний період оренди має бути в межах доступності обладнання: '
                    . $equipmentItem->starts_at->format('d.m.Y H:i')
                    . ' — '
                    . $equipmentItem->ends_at->format('d.m.Y H:i') . '.'
                );
            }
        }

        if ($equipmentItem->status !== 'published') {
            return back()->withInput()->with('error', 'Заявки можна подавати лише на опубліковане обладнання.');
        }

        if ($requestType === 'purchase' && (!$equipmentItem->is_purchasable || $equipmentItem->purchase_price === null)) {
            return back()->withInput()->with('error', 'Це обладнання недоступне для купівлі.');
        }

        if ($needsInstallation && !$equipmentItem->is_installable) {
            return back()->withInput()->with('error', 'Послуга встановлення для цього обладнання недоступна.');
        }

        try {
            $resultMessage = DB::transaction(function () use (
                $user,
                $equipmentItem,
                $requestType,
                $rentStartsAt,
                $rentEndsAt,
                $needsInstallation,
                $installationAddress
            ): string {
                $lockedItem = EquipmentItem::query()
                    ->whereKey($equipmentItem->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedItem->status !== 'published') {
                    return 'error:Заявки можна подавати лише на опубліковане обладнання.';
                }

                if ($needsInstallation && !$lockedItem->is_installable) {
                    return 'error:Послуга встановлення для цього обладнання недоступна.';
                }

                $existingRequest = RentalRequest::query()
                    ->where('user_id', $user->id)
                    ->where('equipment_item_id', $lockedItem->id)
                    ->lockForUpdate()
                    ->first();

                if ($existingRequest && $existingRequest->status === 'active') {
                    return 'error:У вас уже є активна заявка на це обладнання.';
                }

                if ($requestType === 'rental') {
                    if ($rentStartsAt->lte(now())) {
                        return 'error:Час початку оренди не може бути в минулому.';
                    }

                    if ($rentStartsAt->lt($lockedItem->starts_at) || $rentEndsAt->gt($lockedItem->ends_at)) {
                        return 'error:Обраний період виходить за межі доступності обладнання.';
                    }

                    // Перевіряємо перетин лише з активними заявками на оренду
                    $overlappingRentalCount = RentalRequest::query()
                        ->where('equipment_item_id', $lockedItem->id)
                        ->where('request_type', 'rental')
                        ->where('status', 'active')
                        ->where(function ($q) use ($rentStartsAt, $rentEndsAt, $lockedItem) {
                            $q->where(function ($sub) use ($rentStartsAt, $rentEndsAt) {
                                $sub->whereNotNull('rent_starts_at')
                                    ->whereNotNull('rent_ends_at')
                                    ->where('rent_starts_at', '<', $rentEndsAt)
                                    ->where('rent_ends_at', '>', $rentStartsAt);
                            })->orWhere(function ($sub) use ($rentStartsAt, $rentEndsAt, $lockedItem) {
                                // На випадок старих записів без заданого інтервалу
                                $sub->whereNull('rent_starts_at')
                                    ->where('status', 'active')
                                    ->whereRaw('? < ?', [$rentStartsAt, $lockedItem->ends_at])
                                    ->whereRaw('? > ?', [$rentEndsAt, $lockedItem->starts_at]);
                            });
                        })
                        ->lockForUpdate()
                        ->count();

                    if ($overlappingRentalCount >= $lockedItem->capacity) {
                        return 'error:На обраний проміжок часу всі одиниці обладнання вже зайняті.';
                    }

                    $basePrice = (float) $lockedItem->rental_price;
                } else {
                    if (!$lockedItem->is_purchasable || $lockedItem->purchase_price === null) {
                        return 'error:Це обладнання недоступне для купівлі.';
                    }

                    $activePurchaseCount = RentalRequest::query()
                        ->where('equipment_item_id', $lockedItem->id)
                        ->where('request_type', 'purchase')
                        ->where('status', 'active')
                        ->lockForUpdate()
                        ->count();

                    if ($activePurchaseCount >= $lockedItem->stock_quantity) {
                        return 'error:Товар для купівлі закінчився на складі.';
                    }

                    $basePrice = (float) $lockedItem->purchase_price;
                }

                $installCost = $needsInstallation ? (float) $lockedItem->installation_price : 0.0;
                $totalPrice = round($basePrice + $installCost, 2);

                $payload = [
                    'request_type' => $requestType,
                    'rent_starts_at' => $requestType === 'rental' ? $rentStartsAt : null,
                    'rent_ends_at' => $requestType === 'rental' ? $rentEndsAt : null,
                    'needs_installation' => $needsInstallation,
                    'installation_address' => $installationAddress,
                    'total_price' => $totalPrice,
                    'status' => 'active',
                ];

                if ($existingRequest) {
                    $existingRequest->update($payload);
                } else {
                    RentalRequest::create([
                        'user_id' => $user->id,
                        'equipment_item_id' => $lockedItem->id,
                        ...$payload,
                    ]);
                }

                return $requestType === 'purchase'
                    ? 'success:Заявку на купівлю успішно оформлено.'
                    : 'success:Заявку на оренду на обраний час успішно оформлено.';
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Не вдалося оформити заявку. Спробуйте ще раз.');
        }

        [$type, $message] = explode(':', $resultMessage, 2);

        return back()->with($type, $message);
    }

    public function cancel(Request $request, EquipmentItem $equipmentItem): RedirectResponse
    {
        $user = $request->user();

        $updated = DB::transaction(function () use ($user, $equipmentItem): bool {
            $rentalRequest = RentalRequest::query()
                ->where('user_id', $user->id)
                ->where('equipment_item_id', $equipmentItem->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$rentalRequest) {
                return false;
            }

            $rentalRequest->update(['status' => 'cancelled']);

            return true;
        });

        if (!$updated) {
            return back()->with('error', 'Активну заявку для скасування не знайдено.');
        }

        return back()->with('success', 'Заявку скасовано, доступність оновлено.');
    }
}