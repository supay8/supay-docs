<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

/**
 * Lista no paginada; `total` es la cantidad de sucursales.
 */
class BranchList extends JsonSerializableType
{
    /**
     * @var ?array<Branch> $items
     */
    #[JsonProperty('items'), ArrayType([Branch::class])]
    private ?array $items;

    /**
     * @var ?int $total
     */
    #[JsonProperty('total')]
    private ?int $total;

    /**
     * @param array{
     *   items?: ?array<Branch>,
     *   total?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->items = $values['items'] ?? null;
        $this->total = $values['total'] ?? null;
    }

    /**
     * @return ?array<Branch>
     */
    public function getItems(): ?array
    {
        return $this->items;
    }

    /**
     * @param ?array<Branch> $value
     */
    public function setItems(?array $value = null): self
    {
        $this->items = $value;
        $this->_setField('items');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getTotal(): ?int
    {
        return $this->total;
    }

    /**
     * @param ?int $value
     */
    public function setTotal(?int $value = null): self
    {
        $this->total = $value;
        $this->_setField('total');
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
