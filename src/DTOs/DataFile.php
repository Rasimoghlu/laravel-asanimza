<?php

namespace Sarkhanrasimoghlu\AsanImza\DTOs;

final readonly class DataFile
{
    public function __construct(
        public string $content,
        public string $fileName,
        public string $mimeType,
    ) {}

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            'content' => $this->content,
            'fileName' => $this->fileName,
            'mimeType' => $this->mimeType,
        ];
    }
}
