<div class="auth-box">
    <div class="card">
        <div class="card-header !pb-6">
            <h4 class="text-center auth-title">Login</h4>
            <p class="text-center mt-1">Please login to your account to continue.</p>
        </div>
        <div class="card-body">
            <form wire:submit.prevent="login">
                <div class="form-group">
                    <label for="email" class="form-label">Email address</label>
                    <input type="text" class="form-control" id="email" placeholder="Enter email address" wire:model="email" autocomplete="email" autofocus>
                    @error('email')
                    <p class="form-text-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" placeholder="Enter password" autocomplete="current-password" wire:model="password">
                    @error('password')
                    <p class="form-text-error">{{ $message }}</p>
                    @enderror
                </div>
                <button class="btn btn-primary btn-flex w-full mt-10">
                    <span>Login</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="-rotate-90">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>