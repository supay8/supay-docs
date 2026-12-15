<?php

namespace Supay\Invoices\Requests;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class AnnulRequest extends JsonSerializableType
{
    /**
     * @var ?int $codigoMotivo Código del motivo de anulación (catálogo `motivosAnulacion`).
     */
    #[JsonProperty('codigoMotivo')]
    private ?int $codigoMotivo;

    /**
     * @param array{
     *   codigoMotivo?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->codigoMotivo = $values['codigoMotivo'] ?? null;
    }

    /**
     * @return ?int
     */
    public function getCodigoMotivo(): ?int
    {
        return $this->codigoMotivo;
    }

    /**
     * @param ?int $value
     */
    public function setCodigoMotivo(?int $value = null): self
    {
        $this->codigoMotivo = $value;
        $this->_setField('codigoMotivo');
        return $this;
    }
}
