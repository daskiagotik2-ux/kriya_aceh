<?php

namespace App\Support;

use Illuminate\Http\Request;

class AuthCaptcha
{
    public function issue(Request $request): string
    {
        $left = random_int(2, 9);
        $right = random_int(2, 9);
        $request->session()->put('auth_captcha_answer', $left + $right);

        return "{$left} + {$right}";
    }
}
