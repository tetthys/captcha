<?php

declare(strict_types=1);

namespace Tetthys\Captcha\Algorithms;

use Tetthys\Captcha\Contracts\CaptchaAlgorithmInterface;

final class SimpleMathCaptcha implements CaptchaAlgorithmInterface
{
    public function __construct(private readonly int $min = 1, private readonly int $max = 9) {}

    public function generate(): object
    {
        $a = random_int($this->min, $this->max);
        $b = random_int($this->min, $this->max);
        $answer = (string) ($a + $b);
        return (object) [
            'question' => "{$a} + {$b} = ?",
            'answer' => $answer,
        ];
    }
}
