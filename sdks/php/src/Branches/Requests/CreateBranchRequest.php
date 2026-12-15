<?php

namespace Supay\Branches\Requests;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class CreateBranchRequest extends JsonSerializableType
{
    /**
     * @var string $companyId
     */
    #[JsonProperty('companyId')]
    private string $companyId;

    /**
     * @var ?int $codigoSucursal
     */
    #[JsonProperty('codigoSucursal')]
    private ?int $codigoSucursal;

    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    private string $name;

    /**
     * @var ?string $address
     */
    #[JsonProperty('address')]
    private ?string $address;

    /**
     * @param array{
     *   companyId: string,
     *   name: string,
     *   codigoSucursal?: ?int,
     *   address?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->companyId = $values['companyId'];
        $this->codigoSucursal = $values['codigoSucursal'] ?? null;
        $this->name = $values['name'];
        $this->address = $values['address'] ?? null;
    }

    /**
     * @return string
     */
    public function getCompanyId(): string
    {
        return $this->companyId;
    }

    /**
     * @param string $value
     */
    public function setCompanyId(string $value): self
    {
        $this->companyId = $value;
        $this->_setField('companyId');
        return $this;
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
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $value
     */
    public function setName(string $value): self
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
}
