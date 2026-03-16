<?php

namespace Sarkhanrasimoghlu\AsanImza\Contracts;

use Sarkhanrasimoghlu\AsanImza\DTOs\AuthResult;
use Sarkhanrasimoghlu\AsanImza\DTOs\AuthStatusResult;
use Sarkhanrasimoghlu\AsanImza\DTOs\CertificateData;
use Sarkhanrasimoghlu\AsanImza\DTOs\SignFilesResult;
use Sarkhanrasimoghlu\AsanImza\DTOs\SignFileStatusResult;

interface AsanImzaInterface
{
    public function authenticate(
        string $phoneNumber,
        string $userId,
        ?string $language = null,
        ?string $serviceName = null,
        ?string $messageToDisplay = null,
    ): AuthResult;

    public function getAuthStatus(
        int $transactionId,
        string $certificate,
        string $challenge,
    ): AuthStatusResult;

    /**
     * @return array<string, string>
     */
    public function getSigningCertificates(
        string $phoneNumber,
        string $userId,
    ): array;

    /**
     * @param  array<\Sarkhanrasimoghlu\AsanImza\DTOs\DataFile>  $dataFiles
     */
    public function signFiles(
        array $dataFiles,
        string $phoneNumber,
        string $userId,
        string $certIdentifier,
        string $certificate,
        ?string $language = null,
        ?string $serviceName = null,
        ?string $messageToDisplay = null,
    ): SignFilesResult;

    public function getSignFileStatus(
        int $transactionId,
        string $hash,
        string $container,
        string $certificate,
    ): SignFileStatusResult;

    public function getCertificateData(string $certificate): CertificateData;
}
