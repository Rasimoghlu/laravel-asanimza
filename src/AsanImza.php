<?php

namespace Sarkhanrasimoghlu\AsanImza;

use Sarkhanrasimoghlu\AsanImza\Contracts\AsanImzaInterface;
use Sarkhanrasimoghlu\AsanImza\Contracts\JsonRpcClientInterface;
use Sarkhanrasimoghlu\AsanImza\DTOs\AuthResult;
use Sarkhanrasimoghlu\AsanImza\DTOs\AuthStatusResult;
use Sarkhanrasimoghlu\AsanImza\DTOs\CertificateData;
use Sarkhanrasimoghlu\AsanImza\DTOs\DataFile;
use Sarkhanrasimoghlu\AsanImza\DTOs\SignFilesResult;
use Sarkhanrasimoghlu\AsanImza\DTOs\SignFileStatusResult;

class AsanImza implements AsanImzaInterface
{
    public function __construct(
        private readonly JsonRpcClientInterface $rpcClient,
        private readonly string $defaultLanguage,
        private readonly string $defaultServiceName,
    ) {}

    public function authenticate(
        string $phoneNumber,
        string $userId,
        ?string $language = null,
        ?string $serviceName = null,
        ?string $messageToDisplay = null,
    ): AuthResult {
        $params = [
            'phoneNumber' => $phoneNumber,
            'userId' => $userId,
            'language' => $language ?? $this->defaultLanguage,
            'serviceName' => $serviceName ?? $this->defaultServiceName,
        ];

        if ($messageToDisplay !== null) {
            $params['messageToDisplay'] = $messageToDisplay;
        }

        $result = $this->rpcClient->call('authenticate', $params);

        return AuthResult::fromResponse($result);
    }

    public function getAuthStatus(
        int $transactionId,
        string $certificate,
        string $challenge,
    ): AuthStatusResult {
        $result = $this->rpcClient->call('getAuthenticateStatus', [
            'transactionId' => $transactionId,
            'certificate' => $certificate,
            'challenge' => $challenge,
        ]);

        return AuthStatusResult::fromResponse($result);
    }

    /**
     * @return array<string, string>
     */
    public function getSigningCertificates(
        string $phoneNumber,
        string $userId,
    ): array {
        $result = $this->rpcClient->call('getSigningCertificates', [
            'phoneNumber' => $phoneNumber,
            'userId' => $userId,
        ]);

        return $result;
    }

    /**
     * @param  array<DataFile>  $dataFiles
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
    ): SignFilesResult {
        $params = [
            'dataFiles' => array_map(fn (DataFile $file) => $file->toArray(), $dataFiles),
            'phoneNumber' => $phoneNumber,
            'userId' => $userId,
            'certIdentifier' => $certIdentifier,
            'certificate' => $certificate,
            'language' => $language ?? $this->defaultLanguage,
            'serviceName' => $serviceName ?? $this->defaultServiceName,
        ];

        if ($messageToDisplay !== null) {
            $params['messageToDisplay'] = $messageToDisplay;
        }

        $result = $this->rpcClient->call('signFiles', $params);

        return SignFilesResult::fromResponse($result);
    }

    public function getSignFileStatus(
        int $transactionId,
        string $hash,
        string $container,
        string $certificate,
    ): SignFileStatusResult {
        $result = $this->rpcClient->call('getSignFileStatus', [
            'transactionId' => $transactionId,
            'hash' => $hash,
            'container' => $container,
            'certificate' => $certificate,
        ]);

        return SignFileStatusResult::fromResponse($result);
    }

    public function getCertificateData(string $certificate): CertificateData
    {
        $result = $this->rpcClient->call('getCertificateData', [
            'certificate' => $certificate,
        ]);

        return CertificateData::fromResponse($result);
    }
}
