<?php

namespace Sarkhanrasimoghlu\AsanImza\DTOs;

use Sarkhanrasimoghlu\AsanImza\Enums\SignStatus;

final readonly class SignFileStatusResult
{
    public function __construct(
        public SignStatus $status,
        public string $container = '',
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromResponse(array $data): self
    {
        return new self(
            status: SignStatus::from($data['status']),
            container: $data['container'] ?? '',
        );
    }
}
