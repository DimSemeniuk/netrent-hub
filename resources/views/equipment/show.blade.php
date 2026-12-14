@extends('layouts.app')

@section('title', $equipmentItem->title . ' — NetRent Hub')

@section('content')
    <div class="mb-6">
        <a href="{{ route('equipment.index') }}" class="text-sm font-medium text-sky-600 hover:text-sky-700">
            &larr; Повернутися до каталогу
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <!-- Зображення -->
            <div class="lg:col-span-5 bg-slate-100 min-h-72 flex items-center justify-center overflow-hidden">
                @if($equipmentItem->image_path)
                    <img src="{{ asset('storage/' . $equipmentItem->image_path) }}" alt="{{ $equipmentItem->title }}" class="w-full h-full object-cover">
                @else
                    <div class="p-8 text-center">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800 mb-2">
                            {{ $equipmentItem->category->name }}
                        </span>
                        <p class="text-slate-500 text-sm">Фото пристрою ще не завантажено</p>
                    </div>
                @endif
            </div>

            <!-- Детальна інформація -->
            <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                        {{ $equipmentItem->category->name }}
                    </span>
                    @if($equipmentItem->status !== 'published')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                            Статус: {{ $equipmentItem->status }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-4">{{ $equipmentItem->title }}</h1>

                <p class="text-slate-600 leading-relaxed whitespace-pre-line mb-6">
                    {{ $equipmentItem->description }}
                </p>

                @php
                    $activeRentalCount = $equipmentItem->active_requests_count ?? $equipmentItem->activeRequests()->count();
                    $availableRental = $equipmentItem->availableSpotsCount();
                    $availableStock = $equipmentItem->availableStockCount();
                    $defaultStart = old('rent_starts_at', now()->addDay()->setTime(10, 0)->format('Y-m-d\TH:i'));
                    $defaultEnd = old('rent_ends_at', now()->addDays(3)->setTime(18, 0)->format('Y-m-d\TH:i'));
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 rounded-xl p-4 border border-slate-200 mb-6 text-sm">
                    <div>
                        <span class="text-slate-500 block text-xs">Оренда (доступне вікно)</span>
                        <strong class="text-slate-900">
                            {{ number_format($equipmentItem->rental_price, 2) }} грн &bull;
                            {{ $equipmentItem->starts_at->format('d.m.Y H:i') }} — {{ $equipmentItem->ends_at->format('d.m.Y H:i') }}
                        </strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Квота одиниць для оренди</span>
                        <strong class="{{ $availableRental > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $activeRentalCount }} активних / {{ $availableRental }} вільно (з {{ $equipmentItem->capacity }})
                        </strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Купівля</span>
                        @if($equipmentItem->is_purchasable && $equipmentItem->purchase_price !== null)
                            <strong class="text-slate-900">
                                {{ number_format($equipmentItem->purchase_price, 2) }} грн
                                <span class="text-xs font-normal {{ $availableStock > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    (на складі: {{ $availableStock }})
                                </span>
                            </strong>
                        @else
                            <span class="text-slate-400">Лише оренда</span>
                        @endif
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Встановлення та налаштування</span>
                        @if($equipmentItem->is_installable)
                            <strong class="text-slate-900">+ {{ number_format($equipmentItem->installation_price, 2) }} грн</strong>
                        @else
                            <span class="text-slate-400">Не надається</span>
                        @endif
                    </div>
                </div>

                <!-- Блок оформлення заявки -->
                <div class="mt-auto pt-4 border-t border-slate-100">
                    @if($errors->any())
                        <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @guest
                        <div class="p-4 rounded-xl bg-slate-100 text-sm text-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <span>Щоб орендувати, купити або замовити встановлення, увійдіть у систему.</span>
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-sky-600 text-white font-semibold text-center shrink-0">
                                Увійти
                            </a>
                        </div>
                    @else
                        @if($userRequest && $userRequest->status === 'active')
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                                <div class="text-sm text-emerald-900">
                                    <div class="font-semibold">
                                        У вас є активна заявка ({{ $userRequest->request_type === 'purchase' ? 'Купівля' : 'Оренда' }})
                                    </div>
                                    <div class="text-xs text-emerald-700 mt-0.5 space-y-0.5">
                                        @if($userRequest->request_type === 'rental' && $userRequest->rent_starts_at && $userRequest->rent_ends_at)
                                            <div>
                                                Час оренди: <strong>{{ $userRequest->rent_starts_at->format('d.m.Y H:i') }} — {{ $userRequest->rent_ends_at->format('d.m.Y H:i') }}</strong>
                                            </div>
                                        @endif
                                        <div>
                                            Сума: <strong>{{ number_format($userRequest->total_price, 2) }} грн</strong>
                                            @if($userRequest->needs_installation)
                                                &bull; Встановлення за адресою: <strong>{{ $userRequest->installation_address }}</strong>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('requests.cancel', $equipmentItem) }}" data-confirm="Скасувати вашу заявку?">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-sm font-semibold transition cursor-pointer">
                                        Скасувати заявку
                                    </button>
                                </form>
                            </div>
                        @elseif($equipmentItem->status !== 'published')
                            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-sm text-amber-800">
                                Подання заявок на цей об’єкт закрите (статус: {{ $equipmentItem->status }}).
                            </div>
                        @else
                            <form method="POST" action="{{ route('requests.store', $equipmentItem) }}" class="space-y-4">
                                @csrf

                                <div>
                                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-2">Тип замовлення</label>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <label class="flex items-start gap-2.5 p-3 rounded-xl border border-slate-200 cursor-pointer hover:border-sky-400 {{ $equipmentItem->ends_at->lte(now()) ? 'opacity-50' : '' }}">
                                            <input type="radio" name="request_type" value="rental"
                                                   @checked(old('request_type', 'rental') === 'rental')
                                                   @disabled($equipmentItem->ends_at->lte(now()))
                                                   class="mt-1 text-sky-600">
                                            <span class="text-sm">
                                                <strong class="block text-slate-900">Оренда ({{ number_format($equipmentItem->rental_price, 2) }} грн)</strong>
                                                <span class="text-xs text-slate-500">
                                                    @if($equipmentItem->ends_at->lte(now()))
                                                        Період доступності завершився
                                                    @else
                                                        Оберіть дату і час нижче
                                                    @endif
                                                </span>
                                            </span>
                                        </label>

                                        <label class="flex items-start gap-2.5 p-3 rounded-xl border border-slate-200 cursor-pointer hover:border-sky-400 {{ !$equipmentItem->is_purchasable ? 'opacity-50' : '' }}">
                                            <input type="radio" name="request_type" value="purchase"
                                                   @checked(old('request_type') === 'purchase')
                                                   @disabled(!$equipmentItem->is_purchasable || $availableStock <= 0)
                                                   class="mt-1 text-sky-600">
                                            <span class="text-sm">
                                                <strong class="block text-slate-900">
                                                    Купівля
                                                    @if($equipmentItem->purchase_price !== null)
                                                        ({{ number_format($equipmentItem->purchase_price, 2) }} грн)
                                                    @endif
                                                </strong>
                                                <span class="text-xs text-slate-500">
                                                    @if(!$equipmentItem->is_purchasable)
                                                        Не продається
                                                    @elseif($availableStock <= 0)
                                                        Немає на складі
                                                    @else
                                                        На складі: {{ $availableStock }} од.
                                                    @endif
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Вибір часу оренди -->
                                <div id="rental-time-box" class="p-3.5 rounded-xl bg-sky-50/60 border border-sky-200 space-y-3">
                                    <div class="text-xs font-semibold uppercase text-sky-900">
                                        Час оренди (у межах {{ $equipmentItem->starts_at->format('d.m.Y H:i') }} — {{ $equipmentItem->ends_at->format('d.m.Y H:i') }})
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label for="rent_starts_at" class="block text-xs font-medium text-slate-700 mb-1">Початок оренди</label>
                                            <input type="datetime-local" id="rent_starts_at" name="rent_starts_at"
                                                   value="{{ $defaultStart }}"
                                                   min="{{ now()->addMinutes(5)->format('Y-m-d\TH:i') }}"
                                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white focus:border-sky-500 focus:outline-none">
                                        </div>
                                        <div>
                                            <label for="rent_ends_at" class="block text-xs font-medium text-slate-700 mb-1">Завершення оренди</label>
                                            <input type="datetime-local" id="rent_ends_at" name="rent_ends_at"
                                                   value="{{ $defaultEnd }}"
                                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white focus:border-sky-500 focus:outline-none">
                                        </div>
                                    </div>
                                </div>

                                @if($equipmentItem->is_installable)
                                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                                        <label class="flex items-center gap-2.5 text-sm font-medium text-slate-800 cursor-pointer">
                                            <input type="checkbox" id="needs_installation" name="needs_installation" value="1"
                                                   @checked(old('needs_installation'))
                                                   class="rounded border-slate-300 text-sky-600">
                                            <span>Замовити встановлення та налаштування (+ {{ number_format($equipmentItem->installation_price, 2) }} грн)</span>
                                        </label>

                                        <div>
                                            <label for="installation_address" class="block text-xs font-semibold text-slate-600 mb-1">
                                                Адреса встановлення (обов’язково, якщо обрано встановлення)
                                            </label>
                                            <input type="text" id="installation_address" name="installation_address"
                                                   value="{{ old('installation_address') }}"
                                                   placeholder="Наприклад: м. Львів, вул. Шевченка, 12, офіс 4"
                                                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-sky-500 focus:outline-none">
                                        </div>
                                    </div>
                                @endif

                                <button type="submit"
                                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-semibold transition shadow cursor-pointer">
                                    Оформити заявку
                                </button>
                            </form>

                            <script>
                                document.addEventListener('DOMContentLoaded', () => {
                                    const timeBox = document.getElementById('rental-time-box');
                                    const radios = document.querySelectorAll('input[name="request_type"]');
                                    const toggleBox = () => {
                                        const selected = document.querySelector('input[name="request_type"]:checked');
                                        if (timeBox && selected) {
                                            timeBox.style.display = selected.value === 'rental' ? '' : 'none';
                                        }
                                    };
                                    radios.forEach(r => r.addEventListener('change', toggleBox));
                                    toggleBox();
                                });
                            </script>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </div>
@endsection