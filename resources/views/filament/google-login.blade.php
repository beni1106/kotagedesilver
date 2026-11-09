{{-- Tombol "Masuk dengan Google" di halaman login admin (hook AUTH_LOGIN_FORM_AFTER). --}}
<div style="margin-top: 1rem;">
    <x-filament::button tag="a" :href="route('auth.google')" color="gray" style="width: 100%;">
        Masuk dengan Google
    </x-filament::button>
</div>
