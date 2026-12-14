<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\EquipmentItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.equipment.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEquipment($request);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('equipment', 'public');
        }

        $isPurchasable = $request->boolean('is_purchasable');
        $isInstallable = $request->boolean('is_installable');

        EquipmentItem::create([
            'category_id' => $validated['category_id'],
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'description' => $validated['description'],
            'capacity' => $validated['capacity'],
            'rental_price' => $validated['rental_price'],
            'is_purchasable' => $isPurchasable,
            'purchase_price' => $isPurchasable ? $validated['purchase_price'] : null,
            'stock_quantity' => $isPurchasable ? ($validated['stock_quantity'] ?? 0) : 0,
            'is_installable' => $isInstallable,
            'installation_price' => $isInstallable ? ($validated['installation_price'] ?? 0) : 0,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'status' => $validated['status'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Нову позицію обладнання успішно додано.');
    }

    public function edit(EquipmentItem $equipmentItem): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.equipment.edit', compact('equipmentItem', 'categories'));
    }

    public function update(Request $request, EquipmentItem $equipmentItem): RedirectResponse
    {
        $validated = $this->validateEquipment($request);

        $imagePath = $equipmentItem->image_path;

        if ($request->boolean('remove_image') && $imagePath) {
            Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('equipment', 'public');
        }

        $isPurchasable = $request->boolean('is_purchasable');
        $isInstallable = $request->boolean('is_installable');

        $slug = $equipmentItem->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $equipmentItem->id)
            : $equipmentItem->slug;

        $equipmentItem->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'capacity' => $validated['capacity'],
            'rental_price' => $validated['rental_price'],
            'is_purchasable' => $isPurchasable,
            'purchase_price' => $isPurchasable ? $validated['purchase_price'] : null,
            'stock_quantity' => $isPurchasable ? ($validated['stock_quantity'] ?? 0) : 0,
            'is_installable' => $isInstallable,
            'installation_price' => $isInstallable ? ($validated['installation_price'] ?? 0) : 0,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'status' => $validated['status'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Позицію обладнання оновлено.');
    }

    public function destroy(EquipmentItem $equipmentItem): RedirectResponse
    {
        if ($equipmentItem->image_path) {
            Storage::disk('public')->delete($equipmentItem->image_path);
        }

        $equipmentItem->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Позицію обладнання видалено.');
    }

    private function validateEquipment(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'rental_price' => ['required', 'numeric', 'min:0'],
            'is_purchasable' => ['nullable', 'boolean'],
            'purchase_price' => ['nullable', 'numeric', 'min:0', 'required_if:is_purchasable,1'],
            'stock_quantity' => ['nullable', 'integer', 'min:0', 'required_if:is_purchasable,1'],
            'is_installable' => ['nullable', 'boolean'],
            'installation_price' => ['nullable', 'numeric', 'min:0'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'purchase_price.required_if' => 'Вкажіть ціну купівлі, якщо товар доступний для продажу.',
            'stock_quantity.required_if' => 'Вкажіть кількість на складі для продажу.',
            'ends_at.after' => 'Дата завершення має бути пізніше за дату початку.',
        ]);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        if ($baseSlug === '') {
            $baseSlug = 'equipment';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            EquipmentItem::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}