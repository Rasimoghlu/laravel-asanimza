<?php

namespace Sarkhanrasimoghlu\AsanImza\DTOs;

final readonly class SignFilesResult
{
    public function __construct(
        public int $transactionId,
        public string $verificationCode,
        public string $hash,
        public string $container,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromResponse(array $data): self
    {
        return new self(
            transactionId: $data['transactionId'],
            verificationCode: $data['verificationCode'],
            hash: $data['hash'],
            container: $data['container'],
        );
    }
}
