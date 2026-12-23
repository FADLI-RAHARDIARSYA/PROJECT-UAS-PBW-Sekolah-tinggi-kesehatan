<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Portal STIKes Banua Sehat</title>
    <meta name="description" content="Halaman login Portal Admin STIKes Banua Sehat.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&family=Instrument+Sans:wght@400;500;600&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-8">
        <div class="w-full max-w-md flex flex-col gap-6">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-14 h-14 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">health_and_safety</span>
                </div>
                <div class="flex flex-col gap-1">
                    <h1 class="font-headline text-headline-md text-light-primary">Portal Admin STIKes Banua Sehat</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Masuk dengan akun staf akademik untuk mengelola berita, pengumuman, dan lahan praktik klinik.
                    </p>
                </div>
            </div>

            <main class="p-6 sm:p-8 rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-5"
                  x-data="{ showPassword: false }">
                @if (session('status'))
                    <div role="status" class="flex items-start gap-2.5 p-3 rounded bg-light-surface-container-low border border-light-outline-variant">
                        <span class="material-symbols-outlined text-title-lg text-light-primary shrink-0" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md text-light-on-surface">{{ session('status') }}</p>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="flex flex-col gap-5">
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="font-label text-label-md text-light-on-surface">Email Institusi</label>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none">mail</span>
                            <input id="email"
                                   name="email"
                                   type="email"
                                   value="{{ old('email') }}"
                                   placeholder="admin@stikesbanuasehat.ac.id"
                                   inputmode="email"
                                   autocomplete="username"
                                   required
                                   autofocus
                                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                   @class([
                                       'w-full pl-10 pr-3.5 py-2.5 rounded bg-light-surface-container-lowest border text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none',
                                       'border-light-error' => $errors->has('email'),
                                       'border-light-outline-variant' => ! $errors->has('email'),
                                   ])>
                        </div>
                        @error('email')
                            <p id="email-error" role="alert" class="font-body text-body-md text-light-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="font-label text-label-md text-light-on-surface">Kata Sandi</label>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none">lock</span>
                            <input id="password"
                                   name="password"
                                   x-bind:type="showPassword ? 'text' : 'password'"
                                   type="password"
                                   placeholder="Masukkan kata sandi"
                                   autocomplete="current-password"
                                   required
                                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                   @class([
                                       'w-full pl-10 pr-10 py-2.5 rounded bg-light-surface-container-lowest border text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none',
                                       'border-light-error' => $errors->has('password'),
                                       'border-light-outline-variant' => ! $errors->has('password'),
                                   ])>
                            <button type="button"
                                    x-on:click="showPassword = ! showPassword"
                                    x-bind:aria-pressed="showPassword.toString()"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                    class="absolute right-3 text-light-on-surface-variant hover:text-light-primary">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="showPassword ? 'visibility_off' : 'visibility'">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" role="alert" class="font-body text-body-md text-light-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label for="remember" class="inline-flex items-center gap-2 cursor-pointer">
                            <input id="remember"
                                   name="remember"
                                   type="checkbox"
                                   value="1"
                                   @checked(old('remember'))
                                   class="rounded border-light-outline-variant text-light-primary focus:ring-accent">
                            <span class="font-body text-body-md text-light-on-surface-variant">Ingat sesi saya</span>
                        </label>
                        <a href="#" class="font-label text-label-md text-light-secondary hover:underline">Lupa kata sandi?</a>
                    </div>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary transition-colors duration-state-change">
                        <span class="font-label text-label-lg">Masuk ke Dashboard</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    </button>
                </form>
            </main>

            <div class="flex items-center justify-center">
                <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:text-light-secondary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Beranda Portal</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
