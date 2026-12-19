@extends('layouts.app')

@section('title', 'Daftar Pelanggan - Warung Seblak Cingibay')

@section('content')
    <section class="py-12 md:py-20">
        <div class="max-w-md mx-auto px-4">
            <div class="surface-panel p-6 sm:p-8">
                <span class="eyebrow-pill mb-3">Pelanggan Baru</span>
                <h1 class="type-heading text-3xl text-[#790D17]">Daftar Akun</h1>
                <p class="mt-2 text-sm text-[#790D17]/80 leading-relaxed">
                    Buat akun pelanggan Warung Seblak Cingibay agar pesanan otomatis tercatat.
                </p>

                <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="nama"
                            class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Nama
                            Lengkap</label>
                        <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required autofocus
                            placeholder="Nama Anda" class="field-input">
                        @error('nama')
                            <p class="mt-1 text-xs font-medium text-[#C91520]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_wa"
                            class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Nomor
                            WhatsApp</label>
                        <input id="no_wa" type="tel" name="no_wa" value="{{ old('no_wa') }}" required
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

                    <div>
                        <label for="password_confirmation"
                            class="block text-xs font-semibold uppercase tracking-wider text-[#790D17] mb-1.5">Konfirmasi
                            Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            class="field-input">
                    </div>

                    <button type="submit" class="btn-primary w-full">Daftar Sekarang</button>
                </form>

                <p class="mt-6 pt-4 border-t border-[#E8D7A7] text-sm text-center text-[#790D17]/85">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold underline text-[#C91520] hover:text-[#790D17]">Login
                        di sini</a>
                </p>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    @include('partials.footer')
@endsection
