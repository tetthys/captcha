<?php

declare(strict_types=1);

namespace Tetthys\Captcha\Services;

use Tetthys\Captcha\Contracts\CaptchaAlgorithmInterface;
use Tetthys\Captcha\Contracts\CaptchaValidatorInterface;

final class CaptchaService implements CaptchaValidatorInterface
{
    public function __construct(
        private readonly CaptchaAlgorithmInterface $algorithm,
        private readonly CaptchaSession $session,
    ) {}

    public function new(): object
    {
        $captcha = $this->algorithm->generate();
        $this->session->set($captcha->answer);
        return (object) ['question' => $captcha->question];
    }

    public function validate(string $answer, string $input): bool
    {
        return hash_equals(trim($answer), trim($input));
    }

    public function validateCurrent(string $input): bool
    {
        $stored = $this->session->pull();
        return $stored !== null && $this->validate($stored, $input);
    }
}
