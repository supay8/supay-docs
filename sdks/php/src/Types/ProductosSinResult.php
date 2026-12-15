<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class ProductosSinResult extends JsonSerializableType
{
    /**
     * @var array<SinProduct> $items
     */
    #[JsonProperty('items'), ArrayType([SinProduct::class])]
    private array $items;

    /**
     * @var int $limit
     */
    #[JsonProperty('limit')]
    private int $limit;

    /**
     * @var int $offset
     */
    #[JsonProperty('offset')]
    private int $offset;

    /**
     * @var int $total
     */
    #[JsonProperty('total')]
    private int $total;

    /**
     * @param array{
     *   items: array<SinProduct>,
     *   limit: int,
     *   offset: int,
     *   total: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->items = $values['items'];
        $this->limit = $values['limit'];
        $this->offset = $values['offset'];
        $this->total = $values['total'];
    }

    /**
     * @return array<SinProduct>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * @param array<SinProduct> $value
     */
    public function setItems(array $value): self
    {
        $this->items = $value;
        $this->_setField('items');
        return $this;
    }

    /**
     * @return int
     */
    public function getLimit(): int
    {
        return $this->limit;
    }

    /**
     * @param int $value
     */
    public function setLimit(int $value): self
    {
        $this->limit = $value;
        $this->_setField('limit');
        return $this;
    }

    /**
     * @return int
     */
    public function getOffset(): int
    {
        return $this->offset;
    }

    /**
     * @param int $value
     */
    public function setOffset(int $value): self
    {
        $this->offset = $value;
        $this->_setField('offset');
        return $this;
    }

    /**
     * @return int
     */
    public function getTotal(): int
    {
        return $this->total;
    }

    /**
     * @param int $value
     */
    public function setTotal(int $value): self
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
