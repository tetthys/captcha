<?php

declare(strict_types=1);

namespace Tetthys\Captcha\Contracts;

interface CaptchaAlgorithmInterface
{
    public function generate(): object;
}
