<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class SyncOperationError extends JsonSerializableType
{
    /**
     * @var mixed $problem
     */
    #[JsonProperty('problem')]
    private mixed $problem;

    /**
     * @var string $operation
     */
    #[JsonProperty('operation')]
    private string $operation;

    /**
     * @var string $error
     */
    #[JsonProperty('error')]
    private string $error;

    /**
     * @param array{
     *   operation: string,
     *   error: string,
     *   problem?: mixed,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->problem = $values['problem'] ?? null;
        $this->operation = $values['operation'];
        $this->error = $values['error'];
    }

    /**
     * @return mixed
     */
    public function getProblem(): mixed
    {
        return $this->problem;
    }

    /**
     * @param mixed $value
     */
    public function setProblem(mixed $value = null): self
    {
        $this->problem = $value;
        $this->_setField('problem');
        return $this;
    }

    /**
     * @return string
     */
    public function getOperation(): string
    {
        return $this->operation;
    }

    /**
     * @param string $value
     */
    public function setOperation(string $value): self
    {
        $this->operation = $value;
        $this->_setField('operation');
        return $this;
    }

    /**
     * @return string
     */
    public function getError(): string
    {
        return $this->error;
    }

    /**
     * @param string $value
     */
    public function setError(string $value): self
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
