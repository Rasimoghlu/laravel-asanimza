<?php

namespace Sarkhanrasimoghlu\AsanImza\DTOs;

use Sarkhanrasimoghlu\AsanImza\Enums\AuthStatus;

final readonly class AuthStatusResult
{
    public function __construct(
        public AuthStatus $status,
        public string $signature = '',
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromResponse(array $data): self
    {
        return new self(
            status: AuthStatus::from($data['status']),
            signature: $data['signature'] ?? '',
        );
    }
}
