<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0;">Profil Pengguna</h2>
                <p style="font-size: 0.85rem; color: #64748b; margin-top: 2px;">Kelola informasi akun, kata sandi, dan keamanan profil Anda.</p>
            </div>
            <span style="background: #e0f2fe; color: #0284c7; padding: 5px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">
                Role: {{ Auth::user()->role }}
            </span>
        </div>
    </x-slot>

    <div style="background: #f8fafc; min-height: calc(100vh - 130px); padding: 32px 16px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px;">

            <!-- Grid 2 Kolom: Informasi Profil & Ubah Password -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 20px; align-items: start;">

                <!-- Kartu 1: Informasi Profil -->
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-top: 3px solid #0284c7; border-radius: 10px; padding: 24px;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Informasi Profil</h3>
                    <p style="font-size: 0.85rem; color: #64748b; margin-top: 4px; margin-bottom: 20px;">
                        Perbarui nama lengkap dan alamat email akun Anda.
                    </p>

                    <form method="post" action="{{ route('profile.update') }}" style="display: flex; flex-direction: column; gap: 16px;">
                        @csrf
                        @method('patch')

                        <div>
                            <label for="name" style="display: block; font-size: 0.85rem; font-weight: 600; color: #0f172a; margin-bottom: 6px;">Nama Lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                                style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 9px 14px; font-size: 0.875rem; color: #0f172a; outline: none;">
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <label for="email" style="display: block; font-size: 0.85rem; font-weight: 600; color: #0f172a; margin-bottom: 6px;">Alamat Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                                style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 9px 14px; font-size: 0.875rem; color: #0f172a; outline: none;">
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                        <div style="display: flex; align-items: center; gap: 12px; margin-top: 4px;">
                            <button type="submit" style="background: #0284c7; color: #ffffff; padding: 9px 20px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; border: none; cursor: pointer;">
                                Simpan Perubahan
                            </button>
                            @if (session('status') === 'profile-updated')
                                <span style="font-size: 0.85rem; font-weight: 600; color: #0284c7;">Tersimpan.</span>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Kartu 2: Ubah Password -->
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-top: 3px solid #0f172a; border-radius: 10px; padding: 24px;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Ubah Kata Sandi</h3>
                    <p style="font-size: 0.85rem; color: #64748b; margin-top: 4px; margin-bottom: 20px;">
                        Gunakan kata sandi yang panjang dan acak agar akun tetap aman.
                    </p>

                    <form method="post" action="{{ route('password.update') }}" style="display: flex; flex-direction: column; gap: 16px;">
                        @csrf
                        @method('put')

                        <div>
                            <label for="update_password_current_password" style="display: block; font-size: 0.85rem; font-weight: 600; color: #0f172a; margin-bottom: 6px;">Kata Sandi Saat Ini</label>
                            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                                style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 9px 14px; font-size: 0.875rem; color: #0f172a; outline: none;">
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                        </div>

                        <div>
                            <label for="update_password_password" style="display: block; font-size: 0.85rem; font-weight: 600; color: #0f172a; margin-bottom: 6px;">Kata Sandi Baru</label>
                            <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                                style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 9px 14px; font-size: 0.875rem; color: #0f172a; outline: none;">
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <label for="update_password_password_confirmation" style="display: block; font-size: 0.85rem; font-weight: 600; color: #0f172a; margin-bottom: 6px;">Konfirmasi Kata Sandi Baru</label>
                            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                                style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 9px 14px; font-size: 0.875rem; color: #0f172a; outline: none;">
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div style="display: flex; align-items: center; gap: 12px; margin-top: 4px;">
                            <button type="submit" style="background: #0f172a; color: #ffffff; padding: 9px 20px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; border: none; cursor: pointer;">
                                Perbarui Sandi
                            </button>
                            @if (session('status') === 'password-updated')
                                <span style="font-size: 0.85rem; font-weight: 600; color: #0284c7;">Berhasil diperbarui.</span>
                            @endif
                        </div>
                    </form>
                </div>

            </div>

            <!-- Kartu 3: Hapus Akun (Rapi & Satu Tema) -->
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;">
                <div style="max-width: 650px;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0;">Hapus Akun</h3>
                    <p style="font-size: 0.85rem; color: #64748b; margin-top: 4px;">
                        Setelah akun dihapus, seluruh data dan riwayat Anda akan terhapus secara permanen dari sistem.
                    </p>
                </div>
                <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?');">
                    @csrf
                    @method('delete')
                    <button type="submit" style="background: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; padding: 9px 18px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; cursor: pointer;">
                        Hapus Akun
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>