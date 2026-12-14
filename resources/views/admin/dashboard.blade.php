@extends('layouts.app')

@section('title', 'Панель адміністратора - NetRent Hub')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Панель адміністратора</h1>
            <p class="text-sm text-slate-500 mt-1">Керування каталогом обладнання, цінами, складом та заявками</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.requests.index') }}"
               class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold transition">
                Усі заявки ({{ $stats['active_rentals'] + $stats['active_purchases'] }})
            </a>
            <a href="{{ route('admin.equipment.create') }}"
               class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold transition shadow">
                + Додати обладнання
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500">Усього позицій</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_equipment'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500">Опубліковано</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['published_equipment'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500">Активних оренд</div>
            <div class="text-2xl font-extrabold text-sky-600 mt-1">{{ $stats['active_rentals'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500">Активних покупок</div>
            <div class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $stats['active_purchases'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500">Із встановленням</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['installations_count'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500">Користувачів</div>
            <div class="text-2xl font-extrabold text-slate-800 mt-1">{{ $stats['users_count'] }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs uppercase">
                    <th class="py-3.5 px-4">Обладнання</th>
                    <th class="py-3.5 px-4">Категорія</th>
                    <th class="py-3.5 px-4">Оренда (квота / ціна)</th>
                    <th class="py-3.5 px-4">Купівля (склад / ціна)</th>
                    <th class="py-3.5 px-4">Статус</th>
                    <th class="py-3.5 px-4 text-right">Дії</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($equipmentItems as $item)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-slate-100 overflow-hidden shrink-0 flex items-center justify-center text-xs text-slate-400">
                                    @if($item->image_path)
                                        <img src="{{ asset('storage/' . $item->image_path) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        Фото
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('equipment.show', $item) }}" class="font-semibold text-slate-900 hover:text-sky-600">
                                        {{ $item->title }}
                                    </a>
                                    <div class="text-xs text-slate-500">
                                        {{ $item->starts_at->format('d.m.Y') }} — {{ $item->ends_at->format('d.m.Y') }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">{{ $item->category->name }}</td>
                        <td class="py-3.5 px-4 text-slate-700">
                            <div>{{ $item->active_requests_count }} / {{ $item->capacity }} од.</div>
                            <div class="text-xs text-slate-500">{{ number_format($item->rental_price, 2) }} грн</div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700">
                            @if($item->is_purchasable)
                                <div>{{ $item->availableStockCount() }} / {{ $item->stock_quantity }} шт.</div>
                                <div class="text-xs text-emerald-700 font-medium">{{ number_format($item->purchase_price, 2) }} грн</div>
                            @else
                                <span class="text-xs text-slate-400">Не продається</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            @if($item->status === 'published')
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Опубліковано</span>
                            @elseif($item->status === 'draft')
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Чернетка</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Архів</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.equipment.edit', $item) }}"
                               class="inline-block px-3 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-semibold transition">
                                Редагувати
                            </a>
                            <form method="POST" action="{{ route('admin.equipment.destroy', $item) }}"
                                  data-confirm="Видалити «{{ $item->title }}» назавжди?" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition cursor-pointer">
                                    Видалити
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500">Позицій обладнання ще немає.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $equipmentItems->links() }}
    </div>
@endsection