<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" class="block mt-1 w-full"
                type="text" name="name" :value="old('name')"
                required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full"
                type="email" name="email" :value="old('email')"
                required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full"
                type="password" name="password"
                required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                type="password" name="password_confirmation"
                required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="role" value="Daftar Sebagai" />
            <select id="role" name="role" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                <option value="pelanggan" @selected(old('role', 'pelanggan') === 'pelanggan')>Pelanggan</option>
                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div class="mt-4" id="admin-code-box" style="display: none;">
            <x-input-label for="admin_code" value="Kode Rahasia Admin" />
            <x-text-input id="admin_code" class="block mt-1 w-full"
                type="password" name="admin_code" autocomplete="off" />
            <x-input-error :messages="$errors->get('admin_code')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900"
                href="{{ route('login') }}">
                Sudah punya akun?
            </a>

            <x-primary-button class="ms-4">
                Daftar
            </x-primary-button>
        </div>
    </form>

    <script>
        (function () {
            const role = document.getElementById('role');
            const box = document.getElementById('admin-code-box');
            const code = document.getElementById('admin_code');
            function toggle() {
                const isAdmin = role.value === 'admin';
                box.style.display = isAdmin ? 'block' : 'none';
                code.required = isAdmin;
                if (!isAdmin) code.value = '';
            }
            role.addEventListener('change', toggle);
            toggle();
        })();
    </script>
</x-guest-layout>