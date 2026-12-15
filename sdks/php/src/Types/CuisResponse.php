<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use DateTime;
use Supay\Core\Types\Date;
use Supay\Core\Types\ArrayType;

/**
 * CUIS embebido en SetupResult (solo si se solicitó uno nuevo).
 */
class CuisResponse extends JsonSerializableType
{
    /**
     * @var ?string $codigo
     */
    #[JsonProperty('codigo')]
    private ?string $codigo;

    /**
     * @var ?DateTime $fechaVigencia
     */
    #[JsonProperty('fechaVigencia'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $fechaVigencia;

    /**
     * @var ?bool $transaccion
     */
    #[JsonProperty('transaccion')]
    private ?bool $transaccion;

    /**
     * @var ?array<FiscalMessage> $mensajes
     */
    #[JsonProperty('mensajes'), ArrayType([FiscalMessage::class])]
    private ?array $mensajes;

    /**
     * @param array{
     *   codigo?: ?string,
     *   fechaVigencia?: ?DateTime,
     *   transaccion?: ?bool,
     *   mensajes?: ?array<FiscalMessage>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->codigo = $values['codigo'] ?? null;
        $this->fechaVigencia = $values['fechaVigencia'] ?? null;
        $this->transaccion = $values['transaccion'] ?? null;
        $this->mensajes = $values['mensajes'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getCodigo(): ?string
    {
        return $this->codigo;
    }

    /**
     * @param ?string $value
     */
    public function setCodigo(?string $value = null): self
    {
        $this->codigo = $value;
        $this->_setField('codigo');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getFechaVigencia(): ?DateTime
    {
        return $this->fechaVigencia;
    }

    /**
     * @param ?DateTime $value
     */
    public function setFechaVigencia(?DateTime $value = null): self
    {
        $this->fechaVigencia = $value;
        $this->_setField('fechaVigencia');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getTransaccion(): ?bool
    {
        return $this->transaccion;
    }

    /**
     * @param ?bool $value
     */
    public function setTransaccion(?bool $value = null): self
    {
        $this->transaccion = $value;
        $this->_setField('transaccion');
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
