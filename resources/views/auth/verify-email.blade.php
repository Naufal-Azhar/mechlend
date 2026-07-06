@extends('layouts.guest')

@section('title', 'Verifikasi Email - MechaLend')

@section('content')
<div class="rounded-xl border border-slate-800 bg-slate-900/90 p-8 text-center shadow-lg shadow-cyan-500/10">
    <svg class="mx-auto h-12 w-12 text-cyan-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
    </svg>

    <h2 class="mt-4 text-xl font-bold text-slate-100">Verifikasi Email Anda</h2>
    <p class="mt-2 text-sm text-slate-400">
        Sebelum melanjutkan, silakan periksa email Anda untuk link verifikasi.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 rounded-lg bg-emerald-400/10 p-3 text-sm text-emerald-400">
            Link verifikasi baru telah dikirim ke email Anda.
        </div>
    @endif

    <div class="mt-6 flex justify-center gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="rounded-lg bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-300">
                Kirim Ulang Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">
                Logout
            </button>
        </form>
    </div>
</div>
@endsection
