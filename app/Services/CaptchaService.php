<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class CaptchaService
{
    private const SESSION_KEY = 'waspada_math_captcha_answer';

    public static function generateQuestion(): string
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);
        $ops = ['+', '-'];
        $op = $ops[array_rand($ops)];

        if ($op === '-' && $a < $b) {
            [$a, $b] = [$b, $a];
        }

        $answer = $op === '+' ? ($a + $b) : ($a - $b);
        Session::put(self::SESSION_KEY, $answer);

        return "{$a} {$op} {$b} = ?";
    }

    public static function verify(?string $input): bool
    {
        $expected = Session::pull(self::SESSION_KEY);

        if ($expected === null || $input === null || trim($input) === '') {
            return false;
        }

        return (int) trim($input) === (int) $expected;
    }
}