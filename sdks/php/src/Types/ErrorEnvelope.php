<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class ErrorEnvelope extends JsonSerializableType
{
    /**
     * @var ErrorBody $error
     */
    #[JsonProperty('error')]
    private ErrorBody $error;

    /**
     * @param array{
     *   error: ErrorBody,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->error = $values['error'];
    }

    /**
     * @return ErrorBody
     */
    public function getError(): ErrorBody
    {
        return $this->error;
    }

    /**
     * @param ErrorBody $value
     */
    public function setError(ErrorBody $value): self
    {
        $this->error = $value;
        $this->_setField('error');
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
