@extends('layouts.user')

@section('title', 'Profil Saya')
@section('subtitle', 'Kelola informasi akun dan keamanan')

@section('content')
    @php
        $avatar = $user->foto_profile
            ? \Illuminate\Support\Facades\Storage::url($user->foto_profile)
            : asset('assets/landing/img/default-avatar.svg');
    @endphp

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Summary --}}
        <div class="lg:col-span-1">
            <div class="card">
                <div class="card-body text-center">
                    <img src="{{ $avatar }}" alt="Foto profil" class="mx-auto h-24 w-24 rounded-2xl object-cover ring-4 ring-primary-50">
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500">{{ '@'.$user->username }}</p>

                    <div class="mt-5 space-y-3 text-left">
                        <div class="rounded-xl bg-gray-50 px-4 py-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Email</p>
                            <p class="truncate text-sm text-gray-800">{{ $user->email }}</p>
                        </div>
                        <div class="rounded-xl bg-gray-50 px-4 py-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Bergabung</p>
                            <p class="text-sm text-gray-800">{{ $user->created_at?->format('d M Y') }}</p>
                        </div>
                        <div class="rounded-xl bg-gray-50 px-4 py-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Total Order</p>
                            <p class="text-sm text-gray-800">{{ $user->orders()->count() }} pesanan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Forms --}}
        <div class="space-y-6 lg:col-span-2">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Informasi Profil</h3>
                        <p class="text-xs text-gray-400">Perbarui nama, username, email, dan foto profil.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    <div class="card-body space-y-5">
                        <div class="flex items-center gap-4 rounded-xl border border-dashed border-gray-200 p-4">
                            <img src="{{ $avatar }}" alt="Avatar" class="h-16 w-16 rounded-xl object-cover">
                            <div class="flex-1">
                                <label for="foto" class="form-label">Ganti Foto Profil</label>
                                <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png"
                                       class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-primary-700 hover:file:bg-primary-100">
                                <x-input-error class="mt-2" :messages="$errors->get('foto')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <x-input-label for="name" value="Nama Lengkap" />
                                <x-text-input id="name" name="name" type="text" class="mt-1.5"
                                              :value="old('name', $user->name)" required autofocus autocomplete="name" />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>
                            <div>
                                <x-input-label for="username" value="Username" />
                                <x-text-input id="username" name="username" type="text" class="mt-1.5"
                                              :value="old('username', $user->username)" required autocomplete="username" />
                                <x-input-error class="mt-2" :messages="$errors->get('username')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1.5"
                                          :value="old('email', $user->email)" required autocomplete="email" />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-gray-100 px-5 py-4">
                        <x-primary-button>Simpan Perubahan</x-primary-button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Ubah Password</h3>
                        <p class="text-xs text-gray-400">Gunakan password yang panjang dan acak.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="card-body space-y-5">
                        <div>
                            <x-input-label for="current_password" value="Password Saat Ini" />
                            <x-text-input id="current_password" name="current_password" type="password" class="mt-1.5" autocomplete="current-password" />
                            <x-input-error class="mt-2" :messages="$errors->updatePassword->get('current_password')" />
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <x-input-label for="password" value="Password Baru" />
                                <x-text-input id="password" name="password" type="password" class="mt-1.5" autocomplete="new-password" />
                                <x-input-error class="mt-2" :messages="$errors->updatePassword->get('password')" />
                            </div>
                            <div>
                                <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                                <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1.5" autocomplete="new-password" />
                                <x-input-error class="mt-2" :messages="$errors->updatePassword->get('password_confirmation')" />
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-gray-100 px-5 py-4">
                        <x-primary-button>Perbarui Password</x-primary-button>
                    </div>
                </form>
            </div>

            <div class="card border-red-100">
                <div class="card-header">
                    <div>
                        <h3 class="card-title text-red-600">Hapus Akun</h3>
                        <p class="text-xs text-gray-400">Setelah dihapus, semua data akan hilang permanen.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    @method('delete')

                    <div class="card-body">
                        <x-input-label for="delete_password" value="Masukkan Password untuk Konfirmasi" />
                        <x-text-input id="delete_password" name="password" type="password" class="mt-1.5" placeholder="Password" />
                        <x-input-error class="mt-2" :messages="$errors->userDeletion->get('password')" />
                    </div>

                    <div class="flex justify-end border-t border-gray-100 px-5 py-4">
                        <x-danger-button>Hapus Akun</x-danger-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
