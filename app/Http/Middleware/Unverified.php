<?php

namespace App\Http\Middleware;

use App\Helpers\Common;
use App\Mail\AccountVerify;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;

class Unverified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user->email_verified_at == null) {
            $code = Common::codeGenarate($user->email);
            Mail::to($user->email)->queue(new AccountVerify($user, $code));
            return redirect()->route('verify', [
                'email' => encrypt($user->email),
                'indicator' => encrypt('cv'),
            ]);
        }
        

        return $next($request);
    }
}
