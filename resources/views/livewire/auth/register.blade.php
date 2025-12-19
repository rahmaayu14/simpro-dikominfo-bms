<x-layouts.auth>
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-navy-900 mb-2">Daftar Akun</h1>
        <p class="text-slate-600">Buat akun untuk melakukan pengajuan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-navy-900 mb-1">Nama lengkap</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                placeholder="Nama Lengkap"
                class="w-full px-3 py-2.5 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-navy-900 mb-1">Alamat email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autocomplete="email"
                placeholder="email@example.com"
                class="w-full px-3 py-2.5 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="institution" class="block text-sm font-medium text-navy-900 mb-1">Nama Kampus/Sekolah</label>
            <input id="institution" type="text" name="institution" :value="old('institution')" required
                placeholder="Contoh: Universitas Telkom Purwokerto"
                class="w-full px-3 py-2.5 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('institution') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="phone_number" class="block text-sm font-medium text-navy-900 mb-1">Nomor Telepon</label>
            <input id="phone_number" type="text" name="phone_number" :value="old('phone_number')" required
                placeholder="Contoh: 081234567890"
                class="w-full px-3 py-2.5 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('phone_number') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-navy-900 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                placeholder="Password"
                class="w-full px-3 py-2.5 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-navy-900 mb-1">Konfirmasi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                placeholder="Konfirmasi password"
                class="w-full px-3 py-2.5 border border-zinc-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <button type="submit"
            class="w-full py-2.5 px-4 bg-navy-700 hover:bg-navy-800 text-white font-medium rounded-lg transition-colors">
            Buat akun
        </button>
    </form>

    <div class="text-center text-sm text-slate-600 mt-6">
        <span>Sudah punya akun?</span>
        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">Masuk</a>
    </div>
</x-layouts.auth>
