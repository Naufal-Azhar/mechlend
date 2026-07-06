@extends('layouts.guest')

@section('title', 'Reset Password - MechaLend')

@section('content')
<div class="rounded-xl border border-slate-800 bg-slate-900/90 p-8 shadow-lg shadow-cyan-500/10">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $request->email) }}" required readonly
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-400">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Password Baru</label>
            <input type="password" name="password" required
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-1 focus:ring-cyan-400">
            @error('password')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-4 py-2.5 text-slate-100 placeholder-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-1 focus:ring-cyan-400">
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-cyan-400 px-4 py-2.5 font-semibold text-slate-950 shadow-lg shadow-cyan-400/20 hover:bg-cyan-300">
            Reset Password
        </button>
    </form>
</div>
@endsection
