<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use DateTime;
use Supay\Core\Types\Date;

class PointOfSale extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    private ?string $id;

    /**
     * @var ?string $companyId
     */
    #[JsonProperty('companyId')]
    private ?string $companyId;

    /**
     * @var ?string $branchId
     */
    #[JsonProperty('branchId')]
    private ?string $branchId;

    /**
     * @var ?int $codigoSucursal
     */
    #[JsonProperty('codigoSucursal')]
    private ?int $codigoSucursal;

    /**
     * @var ?int $codigoPuntoVenta
     */
    #[JsonProperty('codigoPuntoVenta')]
    private ?int $codigoPuntoVenta;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    private ?string $name;

    /**
     * @var ?string $description
     */
    #[JsonProperty('description')]
    private ?string $description;

    /**
     * @var ?int $tipoPuntoVenta
     */
    #[JsonProperty('tipoPuntoVenta')]
    private ?int $tipoPuntoVenta;

    /**
     * @var ?string $cuis Código CUIS vigente; null si aún no se solicitó. Se obtiene con POST /v1/siat/setup o /v1/siat/cuis.
     */
    #[JsonProperty('cuis')]
    private ?string $cuis;

    /**
     * @var ?bool $isActive
     */
    #[JsonProperty('isActive')]
    private ?bool $isActive;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $createdAt;

    /**
     * @param array{
     *   id?: ?string,
     *   companyId?: ?string,
     *   branchId?: ?string,
     *   codigoSucursal?: ?int,
     *   codigoPuntoVenta?: ?int,
     *   name?: ?string,
     *   description?: ?string,
     *   tipoPuntoVenta?: ?int,
     *   cuis?: ?string,
     *   isActive?: ?bool,
     *   createdAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->companyId = $values['companyId'] ?? null;
        $this->branchId = $values['branchId'] ?? null;
        $this->codigoSucursal = $values['codigoSucursal'] ?? null;
        $this->codigoPuntoVenta = $values['codigoPuntoVenta'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->tipoPuntoVenta = $values['tipoPuntoVenta'] ?? null;
        $this->cuis = $values['cuis'] ?? null;
        $this->isActive = $values['isActive'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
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
    public function getCompanyId(): ?string
    {
        return $this->companyId;
    }

    /**
     * @param ?string $value
     */
    public function setCompanyId(?string $value = null): self
    {
        $this->companyId = $value;
        $this->_setField('companyId');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getBranchId(): ?string
    {
        return $this->branchId;
    }

    /**
     * @param ?string $value
     */
    public function setBranchId(?string $value = null): self
    {
        $this->branchId = $value;
        $this->_setField('branchId');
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
     * @return ?int
     */
    public function getCodigoPuntoVenta(): ?int
    {
        return $this->codigoPuntoVenta;
    }

    /**
     * @param ?int $value
     */
    public function setCodigoPuntoVenta(?int $value = null): self
    {
        $this->codigoPuntoVenta = $value;
        $this->_setField('codigoPuntoVenta');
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
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param ?string $value
     */
    public function setDescription(?string $value = null): self
    {
        $this->description = $value;
        $this->_setField('description');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getTipoPuntoVenta(): ?int
    {
        return $this->tipoPuntoVenta;
    }

    /**
     * @param ?int $value
     */
    public function setTipoPuntoVenta(?int $value = null): self
    {
        $this->tipoPuntoVenta = $value;
        $this->_setField('tipoPuntoVenta');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getCuis(): ?string
    {
        return $this->cuis;
    }

    /**
     * @param ?string $value
     */
    public function setCuis(?string $value = null): self
    {
        $this->cuis = $value;
        $this->_setField('cuis');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getIsActive(): ?bool
    {
        return $this->isActive;
    }

    /**
     * @param ?bool $value
     */
    public function setIsActive(?bool $value = null): self
    {
        $this->isActive = $value;
        $this->_setField('isActive');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    /**
     * @param ?DateTime $value
     */
    public function setCreatedAt(?DateTime $value = null): self
    {
        $this->createdAt = $value;
        $this->_setField('createdAt');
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
