<?php

namespace Supay\Branches\Requests;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class UpdateBranchRequest extends JsonSerializableType
{
    /**
     * @var ?int $codigoSucursal
     */
    #[JsonProperty('codigoSucursal')]
    private ?int $codigoSucursal;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    private ?string $name;

    /**
     * @var ?string $address
     */
    #[JsonProperty('address')]
    private ?string $address;

    /**
     * @var ?bool $active
     */
    #[JsonProperty('active')]
    private ?bool $active;

    /**
     * @param array{
     *   codigoSucursal?: ?int,
     *   name?: ?string,
     *   address?: ?string,
     *   active?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->codigoSucursal = $values['codigoSucursal'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->address = $values['address'] ?? null;
        $this->active = $values['active'] ?? null;
    }

    /**
     * @return ?int
     */
    public function getCodigoSucursal(): ?int
    {
        return $this->codigoSucursal;
    }

    /**
     * @param ?int $value
     */
    public function setCodigoSucursal(?int $value = null): self
    {
        $this->codigoSucursal = $value;
        $this->_setField('codigoSucursal');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param ?string $value
     */
    public function setName(?string $value = null): self
    {
        $this->name = $value;
        $this->_setField('name');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getAddress(): ?string
    {
        return $this->address;
    }

    /**
     * @param ?string $value
     */
    public function setAddress(?string $value = null): self
    {
        $this->address = $value;
        $this->_setField('address');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getActive(): ?bool
    {
        return $this->active;
    }

    /**
     * @param ?bool $value
     */
    public function setActive(?bool $value = null): self
    {
        $this->active = $value;
        $this->_setField('active');
        return $this;
    }
}
