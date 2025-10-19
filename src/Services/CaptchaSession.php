<?php

declare(strict_types=1);

namespace Tetthys\Captcha\Services;

final class CaptchaSession
{
    public function __construct(private readonly \ArrayAccess|object|null $store = null) {}

    public function set(string $answer): void
    {
        if (function_exists('session') && $this->store === null) {
            session()->put('captcha_answer', $answer);
            return;
        }
        $this->store['captcha_answer'] = $answer;
    }

    public function pull(): ?string
    {
        if (function_exists('session') && $this->store === null) {
            $answer = session()->get('captcha_answer');
            session()->forget('captcha_answer');
            return $answer;
        }
        $answer = $this->store['captcha_answer'] ?? null;
        unset($this->store['captcha_answer']);
        return $answer;
    }
}
