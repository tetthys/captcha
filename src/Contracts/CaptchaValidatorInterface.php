<?php

declare(strict_types=1);

namespace Tetthys\Captcha\Contracts;

interface CaptchaValidatorInterface
{
    public function validate(string $answer, string $input): bool;
}
