@extends('layouts.app')

@section('title', 'Вхід — NetRent Hub')

@section('content')
    <div class="max-w-md mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-1">Вхід до NetRent Hub</h1>
        <p class="text-sm text-slate-500 mb-6">Увійдіть, щоб подавати та відстежувати заявки на обладнання</p>

        @if($errors->any())
            <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Пароль</label>
                <input type="password" id="password" name="password" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-sky-600">
                    <span>Запам’ятати мене</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-semibold text-sm transition cursor-pointer">
                Увійти
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Ще немає акаунту?
            <a href="{{ route('register') }}" class="font-semibold text-sky-600 hover:text-sky-700">Зареєструватися</a>
        </p>

        <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-400 space-y-1">
            <div>Тестовий адмін: <code class="text-slate-600">admin@netrent.test</code> / <code class="text-slate-600">Admin12345!</code></div>
            <div>Тестовий користувач: <code class="text-slate-600">oleksandr@netrent.test</code> / <code class="text-slate-600">User12345!</code></div>
        </div>
    </div>
@endsection