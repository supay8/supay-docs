<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class FiscalEventResult extends JsonSerializableType
{
    /**
     * @var ?bool $transaccion
     */
    #[JsonProperty('transaccion')]
    private ?bool $transaccion;

    /**
     * @var ?string $codigoRecepcion
     */
    #[JsonProperty('codigoRecepcion')]
    private ?string $codigoRecepcion;

    /**
     * @var ?array<FiscalMessage> $mensajes
     */
    #[JsonProperty('mensajes'), ArrayType([FiscalMessage::class])]
    private ?array $mensajes;

    /**
     * @param array{
     *   transaccion?: ?bool,
     *   codigoRecepcion?: ?string,
     *   mensajes?: ?array<FiscalMessage>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->transaccion = $values['transaccion'] ?? null;
        $this->codigoRecepcion = $values['codigoRecepcion'] ?? null;
        $this->mensajes = $values['mensajes'] ?? null;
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
     * @return ?string
     */
    public function getCodigoRecepcion(): ?string
    {
        return $this->codigoRecepcion;
    }

    /**
     * @param ?string $value
     */
    public function setCodigoRecepcion(?string $value = null): self
    {
        $this->codigoRecepcion = $value;
        $this->_setField('codigoRecepcion');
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
