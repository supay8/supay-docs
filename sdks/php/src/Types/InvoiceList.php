<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class InvoiceList extends JsonSerializableType
{
    /**
     * @var ?array<Invoice> $items
     */
    #[JsonProperty('items'), ArrayType([Invoice::class])]
    private ?array $items;

    /**
     * @var ?int $total
     */
    #[JsonProperty('total')]
    private ?int $total;

    /**
     * @var ?int $limit
     */
    #[JsonProperty('limit')]
    private ?int $limit;

    /**
     * @var ?int $offset
     */
    #[JsonProperty('offset')]
    private ?int $offset;

    /**
     * @param array{
     *   items?: ?array<Invoice>,
     *   total?: ?int,
     *   limit?: ?int,
     *   offset?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->items = $values['items'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
    }

    /**
     * @return ?array<Invoice>
     */
    public function getItems(): ?array
    {
        return $this->items;
    }

    /**
     * @param ?array<Invoice> $value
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

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
