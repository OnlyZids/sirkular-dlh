@extends('layouts.main')

@section('title', 'Daftar')

@section('content')
<div class="flex min-h-[70vh] items-center justify-center px-4 py-14">
    <div class="w-full max-w-lg">
        <div class="mb-8">
            <h1 class="text-2xl font-bold tracking-tight">Daftar akun warga</h1>
            <p class="mt-2 text-sm text-gray-600">Bergabung dalam gerakan ekonomi sirkular Bondowoso.</p>
        </div>

        <div class="card p-6 sm:p-8" data-reveal>
            <form action="/register" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="label">Nama lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="field">
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="email" class="label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="field">
                        @error('email') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="label">No. WhatsApp</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required inputmode="tel" autocomplete="tel" class="field">
                        @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="password" class="label">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="field">
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="label">Ulangi password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="field">
                </div>

                <button type="submit" class="btn btn-primary w-full">Buat akun</button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-gray-600">
            Sudah punya akun? <a href="/login" class="font-semibold text-green-700 hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
