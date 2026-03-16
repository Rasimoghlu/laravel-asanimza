<?php

namespace Sarkhanrasimoghlu\AsanImza\Contracts;

interface JsonRpcClientInterface
{
    /**
     * @param  array<string, mixed>  $params
     */
    public function call(string $method, array $params): mixed;
}
