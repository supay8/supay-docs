<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class ErrorDetail extends JsonSerializableType
{
    /**
     * @var ?int $code
     */
    #[JsonProperty('code')]
    private ?int $code;

    /**
     * @var ?string $message
     */
    #[JsonProperty('message')]
    private ?string $message;

    /**
     * @param array{
     *   code?: ?int,
     *   message?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->code = $values['code'] ?? null;
        $this->message = $values['message'] ?? null;
    }

    /**
     * @return ?int
     */
    public function getCode(): ?int
    {
        return $this->code;
    }

    /**
     * @param ?int $value
     */
    public function setCode(?int $value = null): self
    {
        $this->code = $value;
        $this->_setField('code');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }

    /**
     * @param ?string $value
     */
    public function setMessage(?string $value = null): self
    {
        $this->message = $value;
        $this->_setField('message');
        return $this;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
