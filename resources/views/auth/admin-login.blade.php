@extends('layouts.app')

@section('title', 'Login Admin - Warung Seblak Cingibay')

@section('content')
    <section class="py-12 md:py-20">
        <div class="max-w-md mx-auto px-4">
            <div
                class="rounded-[16px] bg-[#790D17] text-[#FFF3CF] border-[1.5px] border-[#790D17] p-6 sm:p-8 shadow-lg bg-maroon">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full bg-[#FFD900]/15 text-[#FFD900] text-xs font-semibold mb-3">
                    Area Pengelola
                </span>
                <h1 class="type-heading text-3xl text-[#FFD900]">Login Admin</h1>
                <p class="mt-2 text-sm text-[#FFF3CF]/85 leading-relaxed">
                    Khusus pengelola Warung Seblak Cingibay untuk mengelola stok menu, pesanan, dan laporan penjualan.
                </p>

                <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="login"
                            class="block text-xs font-semibold uppercase tracking-wider text-[#FFF3CF] mb-1.5">Email atau
                            Nomor WhatsApp</label>
                        <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus
                            placeholder="admin@cingibay.test" class="field-input !bg-[#FFFFFF] !border-[#FFD900]">
                        @error('login')
                            <p class="mt-1 text-xs font-medium text-[#FFD900]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password"
                            class="block text-xs font-semibold uppercase tracking-wider text-[#FFF3CF] mb-1.5">Password</label>
                        <input id="password" type="password" name="password" required
                            class="field-input !bg-[#FFFFFF] !border-[#FFD900]">
                        @error('password')
                            <p class="mt-1 text-xs font-medium text-[#FFD900]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full !border-[#FFD900]/40">Masuk Dashboard</button>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    @include('partials.footer')
@endsection
