@extends('layouts.guest')

@section('title', 'Lupa Password - MechaLend')

@section('content')
<div class="rounded-xl border border-slate-800 bg-slate-900/90 p-8 shadow-lg shadow-cyan-500/10">
    <p class="mb-4 text-sm text-slate-400">
        Masukkan email yang terdaftar. Kami akan mengirimkan link untuk mereset password Anda.
    </p>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-emerald-400/10 border border-emerald-400/30 p-3 text-sm text-emerald-400">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-1 focus:ring-cyan-400">
            @error('email')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-cyan-400 px-4 py-2.5 font-semibold text-slate-950 shadow-lg shadow-cyan-400/20 hover:bg-cyan-300">
            Kirim Link Reset
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-slate-400">
        <a href="{{ route('login') }}" class="text-cyan-400 hover:text-cyan-300">&larr; Kembali ke Login</a>
    </p>
</div>
@endsection
