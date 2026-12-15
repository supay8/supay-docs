<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class BatchCompany extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    private ?string $id;

    /**
     * @var ?string $nit
     */
    #[JsonProperty('nit')]
    private ?string $nit;

    /**
     * @var ?string $businessName
     */
    #[JsonProperty('businessName')]
    private ?string $businessName;

    /**
     * @param array{
     *   id?: ?string,
     *   nit?: ?string,
     *   businessName?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->nit = $values['nit'] ?? null;
        $this->businessName = $values['businessName'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param ?string $value
     */
    public function setId(?string $value = null): self
    {
        $this->id = $value;
        $this->_setField('id');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getNit(): ?string
    {
        return $this->nit;
    }

    /**
     * @param ?string $value
     */
    public function setNit(?string $value = null): self
    {
        $this->nit = $value;
        $this->_setField('nit');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getBusinessName(): ?string
    {
        return $this->businessName;
    }

    /**
     * @param ?string $value
     */
    public function setBusinessName(?string $value = null): self
    {
        $this->businessName = $value;
        $this->_setField('businessName');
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
