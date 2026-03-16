<?php

namespace Sarkhanrasimoghlu\AsanImza\DTOs;

final readonly class AuthResult
{
    public function __construct(
        public int $transactionId,
        public string $verificationCode,
        public string $certificate,
        public string $challenge,
        public string $personalCode,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromResponse(array $data): self
    {
        return new self(
            transactionId: $data['transactionId'],
            verificationCode: $data['verificationCode'],
            certificate: $data['certificate'],
            challenge: $data['challenge'],
            personalCode: $data['personalCode'],
        );
    }
}
