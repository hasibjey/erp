<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Models\VerificationCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class VerifyController extends Component
{
    public $email = '';
    public $indicator =  '';
    public $otp = [];

    public function mount()
    {
        $this->email = decrypt(Request()->email);
        $this->indicator = decrypt(Request()->indicator);
    }

    public function verify()
    {
        $this->validate([
            'email' => 'required|email|exists:verification_codes,identifier',
            'otp' => 'required|array'
        ]);

        $this->otp = implode('', $this->otp);

        $this->validate([
            'otp' => 'required|exists:verification_codes,code',
        ]);

        $verifyCode = VerificationCode::where('identifier', $this->email)->first();
        if ($verifyCode->code !== $this->otp) {
            flash()->error('OTP is invalid!');
            return back();
        }

        if (Auth::guard('web')->check() || Auth::guard('admin')->check()) {
            $user = Auth::user() ?? Auth::guard('admin')->user();
            User::where('email', $user->email)->update([
                'email_verified_at' => Carbon::now()
            ]);

            $verifyCode->delete();

            flash()->success('Your account verify successfuly!');

            $defaultRoute = match ($this->indicator) {
                'av' => route('admin.dashboard', absolute: false),
                'cv' => route('dashboard', absolute: false),
                default => route('welcome', absolute: false),
            };

            $this->redirectIntended(
                default: $defaultRoute,
                navigate: true
            );
        } else {
            flash()->success('Your password reset account verify successfuly!');

            $defaultRoute = match ($this->indicator) {
                'av' => 'admin.password.reset',
                'cv' => 'password.reset',
                default => 'welcome',
            };

            return redirect()->route($defaultRoute, [
                'email' => encrypt($this->email),
                'code' => encrypt($this->otp),
            ]);
        }
    }

    public function render()
    {
        if (!VerificationCode::where('identifier', $this->email)->exists()) {
            $this->redirectIntended(
                route('welcome', absolute: false),
                navigate: true
            );
        }
        return view('livewire.auth.verify')->layout('layouts.guest')->title('Account Verify');
    }
}
