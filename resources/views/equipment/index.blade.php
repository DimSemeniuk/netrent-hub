@extends('layouts.app')

@section('title', 'Каталог обладнання — NetRent Hub')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Каталог мережевого обладнання</h1>
        <p class="text-slate-600 text-sm mt-1">Оберіть пристрій, відфільтруйте за категорією або датою початку оренди</p>
    </div>

    <!-- Пошук та фільтрація -->
    <form method="GET" action="{{ route('equipment.index') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-xs font-semibold text-slate-600 uppercase mb-1">Пошук за назвою</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                       placeholder="Наприклад: MikroTik, UniFi..."
                       class="w-full rounded-xl border-slate-300 text-sm px-3.5 py-2 border focus:border-sky-500 focus:outline-none">
            </div>

            <div>
                <label for="category" class="block text-xs font-semibold text-slate-600 uppercase mb-1">Категорія</label>
                <select id="category" name="category"
                        class="w-full rounded-xl border-slate-300 text-sm px-3.5 py-2 border bg-white focus:border-sky-500 focus:outline-none">
                    <option value="">Усі категорії</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="date_from" class="block text-xs font-semibold text-slate-600 uppercase mb-1">Дата початку від</label>
                <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}"
                       class="w-full rounded-xl border-slate-300 text-sm px-3.5 py-2 border focus:border-sky-500 focus:outline-none">
            </div>

            <div>
                <label for="date_to" class="block text-xs font-semibold text-slate-600 uppercase mb-1">Дата початку до</label>
                <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}"
                       class="w-full rounded-xl border-slate-300 text-sm px-3.5 py-2 border focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 mt-4 pt-4 border-t border-slate-100">
            <button type="submit"
                    class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold transition cursor-pointer">
                Застосувати фільтри
            </button>
            <a href="{{ route('equipment.index') }}"
               class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                Скинути
            </a>
            <span class="ml-auto text-xs text-slate-500">
                Знайдено позицій: <strong>{{ $items->total() }}</strong>
            </span>
        </div>
    </form>

    <!-- Список карток -->
    @if($items->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
            <h2 class="text-lg font-bold text-slate-800 mb-1">За вашим запитом обладнання не знайдено</h2>
            <p class="text-sm text-slate-500 mb-4">Спробуйте змінити ключове слово, категорію або діапазон дат.</p>
            <a href="{{ route('equipment.index') }}" class="inline-block px-4 py-2 rounded-xl bg-sky-600 text-white text-sm font-semibold">
                Показати весь каталог
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($items as $item)
                @php $available = $item->availableSpotsCount(); @endphp
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="h-44 bg-slate-100 flex items-center justify-center overflow-hidden">
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-center px-4">
                                <div class="text-xs uppercase tracking-wider font-semibold text-sky-600 mb-1">{{ $item->category->name }}</div>
                                <div class="text-sm text-slate-400">Зображення відсутнє</div>
                            </div>
                        @endif
                    </div>

                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200">
                                {{ $item->category->name }}
                            </span>
                            <span class="text-xs font-semibold {{ $available > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                Доступно місць: {{ $available }} / {{ $item->capacity }}
                            </span>
                        </div>

                        <h2 class="text-lg font-bold text-slate-900 mb-2">{{ $item->title }}</h2>
                        <p class="text-sm text-slate-600 line-clamp-3 mb-4 flex-1">{{ $item->description }}</p>

                        <div class="text-xs text-slate-500 mb-4 pt-3 border-t border-slate-100 space-y-1">
                            <div>Оренда: <strong class="text-slate-800">{{ number_format($item->rental_price, 2) }} грн</strong> &bull; Початок: <strong class="text-slate-700">{{ $item->starts_at->format('d.m.Y H:i') }}</strong></div>
                            @if($item->is_purchasable && $item->purchase_price !== null)
                                <div>Купівля: <strong class="text-emerald-700">{{ number_format($item->purchase_price, 2) }} грн</strong> (склад: {{ $item->availableStockCount() }})</div>
                            @endif
                        </div>

                        <a href="{{ route('equipment.show', $item) }}"
                           class="w-full text-center px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-sm font-semibold transition">
                            Детальніше
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $items->links() }}
        </div>
    @endif
@endsection