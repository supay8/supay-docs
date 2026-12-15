<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class SiatLeyenda extends JsonSerializableType
{
    /**
     * @var ?string $codigoActividad
     */
    #[JsonProperty('codigoActividad')]
    private ?string $codigoActividad;

    /**
     * @var ?string $descripcionLeyenda
     */
    #[JsonProperty('descripcionLeyenda')]
    private ?string $descripcionLeyenda;

    /**
     * @param array{
     *   codigoActividad?: ?string,
     *   descripcionLeyenda?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->codigoActividad = $values['codigoActividad'] ?? null;
        $this->descripcionLeyenda = $values['descripcionLeyenda'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getCodigoActividad(): ?string
    {
        return $this->codigoActividad;
    }

    /**
     * @param ?string $value
     */
    public function setCodigoActividad(?string $value = null): self
    {
        $this->codigoActividad = $value;
        $this->_setField('codigoActividad');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getDescripcionLeyenda(): ?string
    {
        return $this->descripcionLeyenda;
    }

    /**
     * @param ?string $value
     */
    public function setDescripcionLeyenda(?string $value = null): self
    {
        $this->descripcionLeyenda = $value;
        $this->_setField('descripcionLeyenda');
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
