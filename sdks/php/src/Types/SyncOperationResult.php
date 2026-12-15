<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use DateTime;
use Supay\Core\Types\Date;

class SyncOperationResult extends JsonSerializableType
{
    /**
     * @var string $operation
     */
    #[JsonProperty('operation')]
    private string $operation;

    /**
     * @var bool $transaccion
     */
    #[JsonProperty('transaccion')]
    private bool $transaccion;

    /**
     * @var int $codigos
     */
    #[JsonProperty('codigos')]
    private int $codigos;

    /**
     * @var value-of<SyncOperationResultStatus> $status
     */
    #[JsonProperty('status')]
    private string $status;

    /**
     * @var int $rowsSaved
     */
    #[JsonProperty('rowsSaved')]
    private int $rowsSaved;

    /**
     * @var ?DateTime $fechaHora
     */
    #[JsonProperty('fechaHora'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $fechaHora;

    /**
     * @param array{
     *   operation: string,
     *   transaccion: bool,
     *   codigos: int,
     *   status: value-of<SyncOperationResultStatus>,
     *   rowsSaved: int,
     *   fechaHora?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->operation = $values['operation'];
        $this->transaccion = $values['transaccion'];
        $this->codigos = $values['codigos'];
        $this->status = $values['status'];
        $this->rowsSaved = $values['rowsSaved'];
        $this->fechaHora = $values['fechaHora'] ?? null;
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
     * @return bool
     */
    public function getTransaccion(): bool
    {
        return $this->transaccion;
    }

    /**
     * @param bool $value
     */
    public function setTransaccion(bool $value): self
    {
        $this->transaccion = $value;
        $this->_setField('transaccion');
        return $this;
    }

    /**
     * @return int
     */
    public function getCodigos(): int
    {
        return $this->codigos;
    }

    /**
     * @param int $value
     */
    public function setCodigos(int $value): self
    {
        $this->codigos = $value;
        $this->_setField('codigos');
        return $this;
    }

    /**
     * @return value-of<SyncOperationResultStatus>
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @param value-of<SyncOperationResultStatus> $value
     */
    public function setStatus(string $value): self
    {
        $this->status = $value;
        $this->_setField('status');
        return $this;
    }

    /**
     * @return int
     */
    public function getRowsSaved(): int
    {
        return $this->rowsSaved;
    }

    /**
     * @param int $value
     */
    public function setRowsSaved(int $value): self
    {
        $this->rowsSaved = $value;
        $this->_setField('rowsSaved');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getFechaHora(): ?DateTime
    {
        return $this->fechaHora;
    }

    /**
     * @param ?DateTime $value
     */
    public function setFechaHora(?DateTime $value = null): self
    {
        $this->fechaHora = $value;
        $this->_setField('fechaHora');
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
