@extends('layouts.guest')

@section('title', 'Daftar - MechaLend')

@section('content')
<div class="rounded-xl border border-slate-800 bg-slate-900/90 p-8 shadow-lg shadow-cyan-500/10">
    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-rose-500/10 border border-rose-500/30 p-3 text-rose-400 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-1 focus:ring-cyan-400">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">NIM / NIDN</label>
            <input type="text" name="nim_nidn" value="{{ old('nim_nidn') }}" required
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-1 focus:ring-cyan-400">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-1 focus:ring-cyan-400">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Password</label>
            <input type="password" name="password" required
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-1 focus:ring-cyan-400">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-1 focus:ring-cyan-400">
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-cyan-400 px-4 py-2.5 font-semibold text-slate-950 shadow-lg shadow-cyan-400/20 hover:bg-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2 focus:ring-offset-slate-900">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-400">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-medium text-cyan-400 hover:text-cyan-300">Login</a>
    </p>
</div>
@endsection
