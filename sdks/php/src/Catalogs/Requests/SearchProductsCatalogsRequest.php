<?php

namespace Supay\Catalogs\Requests;

use Supay\Core\Json\JsonSerializableType;

class SearchProductsCatalogsRequest extends JsonSerializableType
{
    /**
     * @var ?string $codigoActividad Solo productos de esta actividad.
     */
    private ?string $codigoActividad;

    /**
     * @var ?string $q Texto a buscar en la descripción.
     */
    private ?string $q;

    /**
     * @var ?int $limit
     */
    private ?int $limit;

    /**
     * @var ?int $offset
     */
    private ?int $offset;

    /**
     * @param array{
     *   codigoActividad?: ?string,
     *   q?: ?string,
     *   limit?: ?int,
     *   offset?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->codigoActividad = $values['codigoActividad'] ?? null;
        $this->q = $values['q'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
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
    public function getQ(): ?string
    {
        return $this->q;
    }

    /**
     * @param ?string $value
     */
    public function setQ(?string $value = null): self
    {
        $this->q = $value;
        $this->_setField('q');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getLimit(): ?int
    {
        return $this->limit;
    }

    /**
     * @param ?int $value
     */
    public function setLimit(?int $value = null): self
    {
        $this->limit = $value;
        $this->_setField('limit');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getOffset(): ?int
    {
        return $this->offset;
    }

    /**
     * @param ?int $value
     */
    public function setOffset(?int $value = null): self
    {
        $this->offset = $value;
        $this->_setField('offset');
        return $this;
    }
}
