<?php

namespace App\Exceptions;

use Exception;

class PubMedApiException extends Exception
{
    protected ?string $endpoint;
    protected ?int $httpStatus;

    public function __construct(string $message = "", int $code = 0, ?string $endpoint = null, ?int $httpStatus = null, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->endpoint = $endpoint;
        $this->httpStatus = $httpStatus;
    }

    public function getEndpoint(): ?string
    {
        return $this->endpoint;
    }

    public function getHttpStatus(): ?int
    {
        return $this->httpStatus;
    }
}
