<?php

namespace App\Helpers;

use App\Models\VerificationCode;
use Carbon\Carbon;

class Common
{
    public static function codeGenarate($identifier)
    {
        $code = random_int(10000, 99999);

        VerificationCode::updateOrInsert(
            ['identifier' => $identifier],
            [
                'code' => $code,
                'created_at' => Carbon::now()
            ]
        );

        return $code;
    }
}
