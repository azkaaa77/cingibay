@extends('layouts.app')

@section('title', 'Login Pelanggan - Warung Seblak Cingibay')

@section('content')
    <section class="py-12 md:py-20">
        <div class="max-w-md mx-auto px-4">
            <div class="surface-panel p-6 sm:p-8">
                <span class="eyebrow-pill mb-3">Akun Pelanggan</span>
                <h1 class="type-heading text-3xl text-[#790D17]">Login Pelanggan</h1>
                <p class="mt-2 text-sm text-[#790D17]/80 leading-relaxed">
                    Masuk menggunakan nomor WhatsApp terdaftar untuk checkout dan melihat riwayat pesanan.
                </p>

                <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="no_wa"
                            class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Nomor
                            WhatsApp</label>
                        <input id="no_wa" type="tel" name="no_wa" value="{{ old('no_wa') }}" required autofocus
                            placeholder="081234567890" class="field-input tabular-nums">
                        @error('no_wa')
                            <p class="mt-1 text-xs font-medium text-[#C91520]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password"
                            class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Password</label>
                        <input id="password" type="password" name="password" required class="field-input">
                        @error('password')
                            <p class="mt-1 text-xs font-medium text-[#C91520]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2.5 pt-1">
                        <input id="remember" type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-[#790D17] accent-[#C91520]">
                        <label for="remember" class="text-sm text-[#790D17]">Ingat sesi saya</label>
                    </div>

                    <button type="submit" class="btn-primary w-full">Masuk</button>
                </form>

                <p class="mt-6 pt-4 border-t border-[#E8D7A7] text-sm text-center text-[#790D17]/85">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                        class="font-semibold underline text-[#C91520] hover:text-[#790D17]">Daftar di sini</a>
                </p>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    @include('partials.footer')
@endsection
