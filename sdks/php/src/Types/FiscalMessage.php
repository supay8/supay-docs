<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class FiscalMessage extends JsonSerializableType
{
    /**
     * @var ?int $codigo
     */
    #[JsonProperty('codigo')]
    private ?int $codigo;

    /**
     * @var ?string $descripcion
     */
    #[JsonProperty('descripcion')]
    private ?string $descripcion;

    /**
     * @param array{
     *   codigo?: ?int,
     *   descripcion?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->codigo = $values['codigo'] ?? null;
        $this->descripcion = $values['descripcion'] ?? null;
    }

    /**
     * @return ?int
     */
    public function getCodigo(): ?int
    {
        return $this->codigo;
    }

    /**
     * @param ?int $value
     */
    public function setCodigo(?int $value = null): self
    {
        $this->codigo = $value;
        $this->_setField('codigo');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    /**
     * @param ?string $value
     */
    public function setDescripcion(?string $value = null): self
    {
        $this->descripcion = $value;
        $this->_setField('descripcion');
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
