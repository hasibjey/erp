<?php

use Livewire\Volt\Component;

new class extends Component {
    public function logout()
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();

        $this->redirect('/', navigate: true);
    }
};
?>
<div class="auth-box">
    <div class="card">
        <div class="card-header !pb-6">
            <h4 class="text-center auth-title">Account Verification</h4>
            <p class="mt-2">
                A verification code has been sent to your email address <span class="italic text-black">{{ $email }}</span>.
                Please check
                your email and verify your
                account.
            </p>
        </div>
        <div class="card-body">
            <form wire:submit="verify">
                <input type="hidden" class="form-control" wire:model="email">
                <input type="hidden" class="form-control" wire:model="indicator">
            
                <div class="mb-4">
                    <legend class="block text-gray-700 mb-1">Enter your OTP</legend>
                    <div style="display:flex; gap:10px; justify-content:center;">
                        @for ($i = 0; $i < 5; $i++) <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1"
                            id="code-{{ $i }}" class="otp-input form-control text-center @error('otp') border-red-500 @enderror"
                            autofocus wire:model="otp.{{ $i }}">
                            @endfor
                    </div>
                    @error('otp')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                    @error('email')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            
                <div class="mt-5 flex justify-between gap-3 items-center">
                    <button type="submit"
                        class="bg-blue-500 text-white px-4 py-1 rounded hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        Verification
                    </button>
            
                    <p id="countdown"></p>
            
                    <a type="button" href="" id="resend"
                        class="bg-blue-500 text-white px-4 py-1 rounded hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        style="display:none;">
                        Resend code
                    </a>
                </div>
            </form>
            
            @auth
                <div class="text-center mt-5">
                    <button type="submit" class="cursor-pointer" onclick="event.preventDefault();
                                            document.querySelector('.auth-logout').submit();">Logout</button>
                </div>
            @endauth
        </div>
    </div>
</div>
