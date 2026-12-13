@extends('layouts.app')

@section('title', 'NetRent Hub — Сервіс надання інтернет-обладнання')

@section('content')
    <!-- Hero-блок -->
    <section class="bg-gradient-to-br from-slate-900 via-slate-800 to-sky-950 text-white rounded-2xl p-8 sm:p-12 shadow-lg mb-10">
        <div class="max-w-3xl">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider bg-sky-500/20 text-sky-300 border border-sky-400/30 mb-4">
                Мережева інфраструктура на вимогу
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-4">
                NetRent Hub — зручне бронювання інтернет- та мережевого обладнання
            </h1>
            <p class="text-slate-300 text-base sm:text-lg leading-relaxed mb-6">
                Платформа для підбору та тимчасового надання маршрутизаторів, Wi-Fi 6 точок доступу, PoE-комутаторів і 4G/5G шлюзів для офісів, заходів, навчальних лабораторій та виїзних робіт.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('equipment.index') }}"
                   class="px-6 py-3 rounded-xl bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold transition shadow">
                    Перейти до каталогу
                </a>
                @guest
                    <a href="{{ route('register') }}"
                       class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold border border-white/20 transition">
                        Створити обліковий запис
                    </a>
                @else
                    <a href="{{ route('profile.index') }}"
                       class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold border border-white/20 transition">
                        Мої заявки
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- Категорії -->
    <section class="mb-10">
        <h2 class="text-xl font-bold text-slate-900 mb-4">Категорії обладнання</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('equipment.index', ['category' => $category->id]) }}"
                   class="bg-white p-5 rounded-xl border border-slate-200 hover:border-sky-400 hover:shadow-md transition group">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold text-slate-900 group-hover:text-sky-600 transition">
                            {{ $category->name }}
                        </h3>
                        <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">
                            {{ $category->published_count }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 line-clamp-2">
                        {{ $category->description }}
                    </p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Актуальне обладнання -->
    <section>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Актуальне обладнання</h2>
                <p class="text-sm text-slate-500">Опубліковані позиції з найближчою датою початку видачі</p>
            </div>
            <a href="{{ route('equipment.index') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-700">
                Усі позиції каталогу &rarr;
            </a>
        </div>

        @if($featuredItems->isEmpty())
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">
                Наразі актуальних пропозицій немає. Перегляньте повний каталог пізніше.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredItems as $item)
                    @php $available = $item->availableSpotsCount(); @endphp
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                        <div class="h-44 bg-slate-100 flex items-center justify-center overflow-hidden">
                            @if($item->image_path)
                                <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center px-4 text-slate-400">
                                    <div class="text-xs uppercase tracking-wider font-semibold text-sky-600 mb-1">{{ $item->category->name }}</div>
                                    <div class="text-sm font-medium text-slate-500">Мережеве обладнання</div>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200">
                                    {{ $item->category->name }}
                                </span>
                                <span class="text-xs font-semibold {{ $available > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $available > 0 ? "Доступно: {$available} од." : 'Немає вільних' }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $item->title }}</h3>
                            <p class="text-sm text-slate-600 line-clamp-2 mb-4 flex-1">{{ $item->description }}</p>

                            <div class="text-xs text-slate-500 mb-4 pt-3 border-t border-slate-100">
                                Початок видачі: <strong class="text-slate-700">{{ $item->starts_at->format('d.m.Y H:i') }}</strong>
                            </div>

                            <a href="{{ route('equipment.show', $item) }}"
                               class="w-full text-center px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-sm font-semibold transition">
                                Детальніше
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection