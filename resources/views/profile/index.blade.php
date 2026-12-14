@extends('layouts.app')

@section('title', 'Личный кабинет — NetRent Hub')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $user->name }}</h1>
            <p class="text-sm text-slate-500">{{ $user->email }} &bull; Роль: <span class="font-semibold text-slate-700">{{ $user->role }}</span></p>
        </div>
        <a href="{{ route('equipment.index') }}"
           class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold transition text-center">
            Подобрать оборудование
        </a>
    </div>

    <!-- Активные заявки -->
    <section class="mb-10">
        <h2 class="text-xl font-bold text-slate-900 mb-4">Активные заявки ({{ $activeRequests->count() }})</h2>

        @if($activeRequests->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm text-slate-500">
                У вас пока нет активных заявок. Перейдите в каталог, чтобы забронировать устройство.
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs uppercase">
                            <th class="py-3.5 px-4">Оборудование</th>
                            <th class="py-3.5 px-4">Категория</th>
                            <th class="py-3.5 px-4">Период аренды</th>
                            <th class="py-3.5 px-4">Статус</th>
                            <th class="py-3.5 px-4 text-right">Действие</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($activeRequests as $req)
                            @php $item = $req->equipmentItem; @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-4 font-semibold text-slate-900">
                                    <a href="{{ route('equipment.show', $item) }}" class="hover:text-sky-600">
                                        {{ $item->title }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">{{ $item->category->name }}</td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $item->starts_at->format('d.m.Y H:i') }} — {{ $item->ends_at->format('d.m.Y H:i') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        Активна
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <form method="POST" action="{{ route('requests.cancel', $item) }}"
                                          data-confirm="Отменить заявку на {{ $item->title }}?" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition cursor-pointer">
                                            Отменить
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <!-- История отменённых заявок -->
    <section>
        <h2 class="text-xl font-bold text-slate-900 mb-4">Отменённые заявки ({{ $cancelledRequests->count() }})</h2>

        @if($cancelledRequests->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm text-slate-500">
                Отменённых заявок нет.
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs uppercase">
                            <th class="py-3.5 px-4">Оборудование</th>
                            <th class="py-3.5 px-4">Категория</th>
                            <th class="py-3.5 px-4">Обновлено</th>
                            <th class="py-3.5 px-4">Статус</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($cancelledRequests as $req)
                            @php $item = $req->equipmentItem; @endphp
                            <tr>
                                <td class="py-3.5 px-4 font-medium text-slate-700">
                                    <a href="{{ route('equipment.show', $item) }}" class="hover:text-sky-600">
                                        {{ $item->title }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-4 text-slate-500">{{ $item->category->name }}</td>
                                <td class="py-3.5 px-4 text-slate-500">{{ $req->updated_at->format('d.m.Y H:i') }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                        Отменена
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection