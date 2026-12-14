@extends('layouts.app')

@section('title', 'Редагувати обладнання - Адмінпанель')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-sky-600 hover:text-sky-700">
            &larr; Назад до панелі адміністратора
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Редагування: {{ $equipmentItem->title }}</h1>

        <form method="POST" action="{{ route('admin.equipment.update', $equipmentItem) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.equipment._form')

            <div class="mt-8 pt-5 border-t border-slate-100 flex items-center gap-3">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold transition cursor-pointer">
                    Оновити дані
                </button>
                <a href="{{ route('admin.dashboard') }}"
                   class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Скасувати
                </a>
            </div>
        </form>
    </div>
@endsection