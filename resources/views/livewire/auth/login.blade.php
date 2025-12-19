<x-layouts.auth>
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-navy-900 mb-2">Masuk</h1>
        <p class="text-slate-600">Selamat datang di website SIMPRO</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-navy-900 mb-1">Alamat email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="email"
                placeholder="email@example.com"
                class="w-full px-3 py-2.5 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-sm font-medium text-navy-900">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-700">Lupa password?</a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                placeholder="Masukkan password"
                class="w-full px-3 py-2.5 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center">
            <input id="remember" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                class="w-4 h-4 text-blue-600 border-zinc-300 rounded focus:ring-blue-500">
            <label for="remember" class="ml-2 text-sm text-navy-700">Remember me</label>
        </div>

        <button type="submit"
            class="w-full py-2.5 px-4 bg-navy-700 hover:bg-navy-800 text-white font-medium rounded-lg transition-colors">
            Masuk
        </button>
    </form>

    <div class="text-center text-sm text-slate-600 mt-6">
        <span>Belum punya akun?</span>
        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium">Daftar</a>
    </div>
</x-layouts.auth>
