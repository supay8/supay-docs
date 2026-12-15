<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use DateTime;
use Supay\Core\Types\Date;

class SinProduct extends JsonSerializableType
{
    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    private string $id;

    /**
     * @var string $companyId
     */
    #[JsonProperty('companyId')]
    private string $companyId;

    /**
     * @var int $codigoProductoSin
     */
    #[JsonProperty('codigoProductoSin')]
    private int $codigoProductoSin;

    /**
     * @var string $codigoActividad
     */
    #[JsonProperty('codigoActividad')]
    private string $codigoActividad;

    /**
     * @var string $descripcion
     */
    #[JsonProperty('descripcion')]
    private string $descripcion;

    /**
     * @var bool $active
     */
    #[JsonProperty('active')]
    private bool $active;

    /**
     * @var ?DateTime $syncedAt
     */
    #[JsonProperty('syncedAt'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $syncedAt;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $createdAt;

    /**
     * @var ?DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $updatedAt;

    /**
     * @param array{
     *   id: string,
     *   companyId: string,
     *   codigoProductoSin: int,
     *   codigoActividad: string,
     *   descripcion: string,
     *   active: bool,
     *   syncedAt?: ?DateTime,
     *   createdAt?: ?DateTime,
     *   updatedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->companyId = $values['companyId'];
        $this->codigoProductoSin = $values['codigoProductoSin'];
        $this->codigoActividad = $values['codigoActividad'];
        $this->descripcion = $values['descripcion'];
        $this->active = $values['active'];
        $this->syncedAt = $values['syncedAt'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * @param string $value
     */
    public function setId(string $value): self
    {
        $this->id = $value;
        $this->_setField('id');
        return $this;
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
     * @return int
     */
    public function getCodigoProductoSin(): int
    {
        return $this->codigoProductoSin;
    }

    /**
     * @param int $value
     */
    public function setCodigoProductoSin(int $value): self
    {
        $this->codigoProductoSin = $value;
        $this->_setField('codigoProductoSin');
        return $this;
    }

    /**
     * @return string
     */
    public function getCodigoActividad(): string
    {
        return $this->codigoActividad;
    }

    /**
     * @param string $value
     */
    public function setCodigoActividad(string $value): self
    {
        $this->codigoActividad = $value;
        $this->_setField('codigoActividad');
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
     * @return bool
     */
    public function getActive(): bool
    {
        return $this->active;
    }

    /**
     * @param bool $value
     */
    public function setActive(bool $value): self
    {
        $this->active = $value;
        $this->_setField('active');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getSyncedAt(): ?DateTime
    {
        return $this->syncedAt;
    }

    /**
     * @param ?DateTime $value
     */
    public function setSyncedAt(?DateTime $value = null): self
    {
        $this->syncedAt = $value;
        $this->_setField('syncedAt');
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
     * @return ?DateTime
     */
    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    /**
     * @param ?DateTime $value
     */
    public function setUpdatedAt(?DateTime $value = null): self
    {
        $this->updatedAt = $value;
        $this->_setField('updatedAt');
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
