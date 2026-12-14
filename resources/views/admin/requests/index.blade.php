@extends('layouts.app')

@section('title', 'Заявки користувачів — Адмінпанель')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Усі заявки користувачів</h1>
            <p class="text-sm text-slate-500">Журнал оренд, покупок та замовлень на встановлення</p>
        </div>
        <a href="{{ route('admin.dashboard') }}"
           class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition">
            &larr; До списку обладнання
        </a>
    </div>

    <!-- Фільтри -->
    <form method="GET" action="{{ route('admin.requests.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm mb-6 flex flex-wrap items-end gap-4">
        <div>
            <label for="type" class="block text-xs font-semibold uppercase text-slate-600 mb-1">Тип замовлення</label>
            <select id="type" name="type" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Усі типи</option>
                <option value="rental" @selected(request('type') === 'rental')>Оренда</option>
                <option value="purchase" @selected(request('type') === 'purchase')>Купівля</option>
            </select>
        </div>

        <div>
            <label for="status" class="block text-xs font-semibold uppercase text-slate-600 mb-1">Статус</label>
            <select id="status" name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Усі статуси</option>
                <option value="active" @selected(request('status') === 'active')>Активні</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Скасовані</option>
            </select>
        </div>

        <button type="submit" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold cursor-pointer">
            Фільтрувати
        </button>
        <a href="{{ route('admin.requests.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-sm">
            Скинути
        </a>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs uppercase">
                    <th class="py-3.5 px-4">Користувач</th>
                    <th class="py-3.5 px-4">Обладнання</th>
                    <th class="py-3.5 px-4">Тип і час оренди</th>
                    <th class="py-3.5 px-4">Встановлення</th>
                    <th class="py-3.5 px-4">Сума</th>
                    <th class="py-3.5 px-4">Статус</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($requests as $req)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-slate-900">{{ $req->user->name }}</div>
                            <div class="text-xs text-slate-500">{{ $req->user->email }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <a href="{{ route('equipment.show', $req->equipmentItem) }}" class="font-medium text-slate-800 hover:text-sky-600">
                                {{ $req->equipmentItem->title }}
                            </a>
                            <div class="text-xs text-slate-500">{{ $req->equipmentItem->category->name }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700">
                            <span class="font-semibold">{{ $req->request_type === 'purchase' ? 'Купівля' : 'Оренда' }}</span>
                            @if($req->request_type === 'rental' && $req->rent_starts_at && $req->rent_ends_at)
                                <div class="text-xs text-slate-500 mt-0.5">
                                    {{ $req->rent_starts_at->format('d.m.Y H:i') }} — {{ $req->rent_ends_at->format('d.m.Y H:i') }}
                                </div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-slate-700">
                            @if($req->needs_installation)
                                <span class="text-xs font-semibold text-sky-700">Так</span>
                                <div class="text-xs text-slate-500">{{ $req->installation_address }}</div>
                            @else
                                <span class="text-xs text-slate-400">Ні</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-900">
                            {{ number_format($req->total_price, 2) }} грн
                        </td>
                        <td class="py-3.5 px-4">
                            @if($req->status === 'active')
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Активна</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">Скасована</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500">Заявок не знайдено.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $requests->links() }}
    </div>
@endsection