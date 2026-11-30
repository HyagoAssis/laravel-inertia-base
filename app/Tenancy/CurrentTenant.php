<?php

namespace App\Tenancy;

use App\Models\User;

class CurrentTenant
{
    private ?User $user = null;

    private bool $withoutFallback = false;

    public function set(?User $user): void
    {
        $this->user = $user;
    }

    public function user(): ?User
    {
        if ($this->user !== null) {
            return $this->user;
        }

        if ($this->withoutFallback) {
            return null;
        }

        return auth()->user();
    }

    public function id(): ?int
    {
        return $this->user()?->id;
    }

    public function check(): bool
    {
        return $this->id() !== null;
    }

    public function forget(): void
    {
        $this->user = null;
    }

    public function runWithout(callable $callback): mixed
    {
        $previousUser = $this->user;
        $previousWithoutFallback = $this->withoutFallback;

        $this->user = null;
        $this->withoutFallback = true;

        try {
            return $callback();
        } finally {
            $this->user = $previousUser;
            $this->withoutFallback = $previousWithoutFallback;
        }
    }
}
