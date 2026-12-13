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

                <!-- Характеристики періоду та місць -->
                @php
                    $activeCount = $equipmentItem->active_requests_count;
                    $available = $equipmentItem->availableSpotsCount();
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 rounded-xl p-4 border border-slate-200 mb-6 text-sm">
                    <div>
                        <span class="text-slate-500 block text-xs">Початок періоду оренди</span>
                        <strong class="text-slate-900">{{ $equipmentItem->starts_at->format('d.m.Y H:i') }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Завершення періоду оренди</span>
                        <strong class="text-slate-900">{{ $equipmentItem->ends_at->format('d.m.Y H:i') }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Максимальна кількість одиниць</span>
                        <strong class="text-slate-900">{{ $equipmentItem->capacity }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Активні заявки / Доступно</span>
                        <strong class="{{ $available > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $activeCount }} зайнято / {{ $available }} вільно
                        </strong>
                    </div>
                </div>

                <!-- Блок дій із заявкою -->
                <div class="mt-auto pt-4 border-t border-slate-100">
                    @guest
                        <div class="p-4 rounded-xl bg-slate-100 text-sm text-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <span>Щоб подати заявку на це обладнання, увійдіть у систему або зареєструйтеся.</span>
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-sky-600 text-white font-semibold text-center shrink-0">
                                Увійти
                            </a>
                        </div>
                    @else
                        @if($userRequest && $userRequest->status === 'active')
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                                <span class="text-sm font-medium text-emerald-800">
                                    Ви вже подали активну заявку на це обладнання.
                                </span>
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
                        @elseif($equipmentItem->starts_at->isPast())
                            <div class="p-4 rounded-xl bg-slate-100 text-sm text-slate-600">
                                Період початку оренди вже настав — подання нових заявок недоступне.
                            </div>
                        @elseif($available <= 0)
                            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm font-medium text-rose-700">
                                Усі доступні одиниці цього обладнання вже заброньовано.
                            </div>
                        @else
                            <form method="POST" action="{{ route('requests.store', $equipmentItem) }}">
                                @csrf
                                <button type="submit"
                                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-semibold transition shadow cursor-pointer">
                                    Подати заявку на обладнання
                                </button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </div>
@endsection