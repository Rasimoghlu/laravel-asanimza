<?php

namespace Sarkhanrasimoghlu\AsanImza\Exceptions;

class JsonRpcException extends AsanImzaException
{
    private int $errorCode;

    private string $errorMessage;

    public function __construct(int $errorCode, string $errorMessage)
    {
        $this->errorCode = $errorCode;
        $this->errorMessage = $errorMessage;

        parent::__construct(
            message: "JSON-RPC Error [{$errorCode}]: {$errorMessage}",
            code: $errorCode,
            context: [
                'error_code' => $errorCode,
                'error_message' => $errorMessage,
            ],
        );
    }

    public function getErrorCode(): int
    {
        return $this->errorCode;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }

    /**
     * @param  array{code: int, message: string}  $error
     */
    public static function fromResponse(array $error): self
    {
        return new self(
            errorCode: $error['code'] ?? 0,
            errorMessage: $error['message'] ?? 'Unknown JSON-RPC error',
        );
    }
}
