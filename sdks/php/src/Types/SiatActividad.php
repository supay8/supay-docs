<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class SiatActividad extends JsonSerializableType
{
    /**
     * @var string $codigoCaeb
     */
    #[JsonProperty('codigoCaeb')]
    private string $codigoCaeb;

    /**
     * @var string $descripcion
     */
    #[JsonProperty('descripcion')]
    private string $descripcion;

    /**
     * @var ?string $tipoActividad
     */
    #[JsonProperty('tipoActividad')]
    private ?string $tipoActividad;

    /**
     * @param array{
     *   codigoCaeb: string,
     *   descripcion: string,
     *   tipoActividad?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->codigoCaeb = $values['codigoCaeb'];
        $this->descripcion = $values['descripcion'];
        $this->tipoActividad = $values['tipoActividad'] ?? null;
    }

    /**
     * @return string
     */
    public function getCodigoCaeb(): string
    {
        return $this->codigoCaeb;
    }

    /**
     * @param string $value
     */
    public function setCodigoCaeb(string $value): self
    {
        $this->codigoCaeb = $value;
        $this->_setField('codigoCaeb');
        return $this;
    }

    /**
     * @return string
     */
    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    /**
     * @param string $value
     */
    public function setDescripcion(string $value): self
    {
        $this->descripcion = $value;
        $this->_setField('descripcion');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getTipoActividad(): ?string
    {
        return $this->tipoActividad;
    }

    /**
     * @param ?string $value
     */
    public function setTipoActividad(?string $value = null): self
    {
        $this->tipoActividad = $value;
        $this->_setField('tipoActividad');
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
