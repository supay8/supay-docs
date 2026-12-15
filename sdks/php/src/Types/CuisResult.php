<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use DateTime;
use Supay\Core\Types\Date;
use Supay\Core\Types\ArrayType;

/**
 * Respuesta de POST /v1/siat/cuis. `fechaVigencia` es RFC3339.
 */
class CuisResult extends JsonSerializableType
{
    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    private bool $success;

    /**
     * @var string $cuis
     */
    #[JsonProperty('cuis')]
    private string $cuis;

    /**
     * @var DateTime $fechaVigencia
     */
    #[JsonProperty('fechaVigencia'), Date(Date::TYPE_DATETIME)]
    private DateTime $fechaVigencia;

    /**
     * @var ?array<FiscalMessage> $mensajes
     */
    #[JsonProperty('mensajes'), ArrayType([FiscalMessage::class])]
    private ?array $mensajes;

    /**
     * @param array{
     *   success: bool,
     *   cuis: string,
     *   fechaVigencia: DateTime,
     *   mensajes?: ?array<FiscalMessage>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->success = $values['success'];
        $this->cuis = $values['cuis'];
        $this->fechaVigencia = $values['fechaVigencia'];
        $this->mensajes = $values['mensajes'] ?? null;
    }

    /**
     * @return bool
     */
    public function getSuccess(): bool
    {
        return $this->success;
    }

    /**
     * @param bool $value
     */
    public function setSuccess(bool $value): self
    {
        $this->success = $value;
        $this->_setField('success');
        return $this;
    }

    /**
     * @return string
     */
    public function getCuis(): string
    {
        return $this->cuis;
    }

    /**
     * @param string $value
     */
    public function setCuis(string $value): self
    {
        $this->cuis = $value;
        $this->_setField('cuis');
        return $this;
    }

    /**
     * @return DateTime
     */
    public function getFechaVigencia(): DateTime
    {
        return $this->fechaVigencia;
    }

    /**
     * @param DateTime $value
     */
    public function setFechaVigencia(DateTime $value): self
    {
        $this->fechaVigencia = $value;
        $this->_setField('fechaVigencia');
        return $this;
    }

    /**
     * @return ?array<FiscalMessage>
     */
    public function getMensajes(): ?array
    {
        return $this->mensajes;
    }

    /**
     * @param ?array<FiscalMessage> $value
     */
    public function setMensajes(?array $value = null): self
    {
        $this->mensajes = $value;
        $this->_setField('mensajes');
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
