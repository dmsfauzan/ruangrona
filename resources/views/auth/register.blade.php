<x-guest-layout>
    <h2 class="text-center text-xl font-bold text-gray-800">Daftar Akun</h2>
    <p class="mt-1 text-center text-sm text-gray-500">Buat akun untuk mulai booking paket foto.</p>

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                          :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="username" value="Username" />
            <x-text-input id="username" name="username" type="text" class="mt-1 block w-full"
                          :value="old('username')" required autocomplete="username" placeholder="huruf, angka, - atau _" />
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                          :value="old('email')" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
                          required autocomplete="new-password" />
            <x-input-error class="mt-2" :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full"
                          required autocomplete="new-password" />
            <x-input-error class="mt-2" :messages="$errors->get('password_confirmation')" />
        </div>

        <div>
            <x-input-label for="foto" value="Foto Profil (opsional)" />
            <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png"
                   class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-primary-700 hover:file:bg-primary-100">
            <x-input-error class="mt-2" :messages="$errors->get('foto')" />
        </div>

        <x-primary-button class="w-full justify-center py-2.5">
            Daftar
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-medium text-primary-600 hover:text-primary-800">Login di sini</a>
    </p>
</x-guest-layout>
