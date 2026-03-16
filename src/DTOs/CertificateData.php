<?php

namespace Sarkhanrasimoghlu\AsanImza\DTOs;

use Sarkhanrasimoghlu\AsanImza\Enums\CertType;

final readonly class CertificateData
{
    public function __construct(
        public string $firstName,
        public string $surname,
        public string $personalCode,
        public ?string $organizationName = null,
        public ?string $organizationCode = null,
        public ?string $role = null,
        public ?string $informationSystemName = null,
        public ?CertType $certType = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromResponse(array $data): self
    {
        return new self(
            firstName: $data['firstName'],
            surname: $data['surname'],
            personalCode: $data['personalCode'],
            organizationName: $data['organizationName'] ?? null,
            organizationCode: $data['organizationCode'] ?? null,
            role: $data['role'] ?? null,
            informationSystemName: $data['informationSystemName'] ?? null,
            certType: isset($data['certType']) ? CertType::tryFrom($data['certType']) : null,
        );
    }
}
