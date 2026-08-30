<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section class="space-y-6">
    <header class="border-b border-slate-100 pb-4">
        <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <span>Perbarui Password</span>
        </h3>
        <p class="mt-1 text-xs text-slate-500">
            Pastikan akun Anda menggunakan kombinasi kata sandi yang aman dan kuat.
        </p>
    </header>

    <form wire:submit="updatePassword" class="space-y-5 max-w-xl">
        <div class="space-y-1.5">
            <label for="update_password_current_password" class="block text-xs font-bold text-slate-700">Password Saat Ini</label>
            <input wire:model="current_password" id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" />
            <x-input-error :messages="$errors->get('current_password')" class="mt-1" />
        </div>

        <div class="space-y-1.5">
            <label for="update_password_password" class="block text-xs font-bold text-slate-700">Password Baru</label>
            <input wire:model="password" id="update_password_password" name="password" type="password" autocomplete="new-password"
                   placeholder="••••••••"
                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="space-y-1.5">
            <label for="update_password_password_confirmation" class="block text-xs font-bold text-slate-700">Konfirmasi Password Baru</label>
            <input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                   placeholder="••••••••"
                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg transition-all flex items-center gap-2">
                <span>Perbarui Password</span>
            </button>

            <x-action-message class="text-xs font-bold text-emerald-600" on="password-updated">
                {{ __('Password berhasil diperbarui.') }}
            </x-action-message>
        </div>
    </form>
</section>
