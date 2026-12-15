<?php

namespace Supay\Pos\Requests;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class CreatePosRequest extends JsonSerializableType
{
    /**
     * @var string $branchId
     */
    #[JsonProperty('branchId')]
    private string $branchId;

    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    private string $name;

    /**
     * @var string $description
     */
    #[JsonProperty('description')]
    private string $description;

    /**
     * @var ?int $tipoPuntoVenta
     */
    #[JsonProperty('tipoPuntoVenta')]
    private ?int $tipoPuntoVenta;

    /**
     * @var ?bool $isActive
     */
    #[JsonProperty('isActive')]
    private ?bool $isActive;

    /**
     * @param array{
     *   branchId: string,
     *   name: string,
     *   description: string,
     *   tipoPuntoVenta?: ?int,
     *   isActive?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->branchId = $values['branchId'];
        $this->name = $values['name'];
        $this->description = $values['description'];
        $this->tipoPuntoVenta = $values['tipoPuntoVenta'] ?? null;
        $this->isActive = $values['isActive'] ?? null;
    }

    /**
     * @return string
     */
    public function getBranchId(): string
    {
        return $this->branchId;
    }

    /**
     * @param string $value
     */
    public function setBranchId(string $value): self
    {
        $this->branchId = $value;
        $this->_setField('branchId');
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
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * @param string $value
     */
    public function setDescription(string $value): self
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
}
