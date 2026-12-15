<?php

namespace Supay\Catalogs\Requests;

use Supay\Core\Json\JsonSerializableType;

class GetEmissionBootstrapCatalogsRequest extends JsonSerializableType
{
    /**
     * @var ?string $codigoActividad
     */
    private ?string $codigoActividad;

    /**
     * @param array{
     *   codigoActividad?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->codigoActividad = $values['codigoActividad'] ?? null;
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
}
