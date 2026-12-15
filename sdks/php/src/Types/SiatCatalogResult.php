<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class SiatCatalogResult extends JsonSerializableType
{
    /**
     * @var string $tipo
     */
    #[JsonProperty('tipo')]
    private string $tipo;

    /**
     * @var int $cantidad
     */
    #[JsonProperty('cantidad')]
    private int $cantidad;

    /**
     * @var array<mixed> $items
     */
    #[JsonProperty('items'), ArrayType(['mixed'])]
    private array $items;

    /**
     * @param array{
     *   tipo: string,
     *   cantidad: int,
     *   items: array<mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->tipo = $values['tipo'];
        $this->cantidad = $values['cantidad'];
        $this->items = $values['items'];
    }

    /**
     * @return string
     */
    public function getTipo(): string
    {
        return $this->tipo;
    }

    /**
     * @param string $value
     */
    public function setTipo(string $value): self
    {
        $this->tipo = $value;
        $this->_setField('tipo');
        return $this;
    }

    /**
     * @return int
     */
    public function getCantidad(): int
    {
        return $this->cantidad;
    }

    /**
     * @param int $value
     */
    public function setCantidad(int $value): self
    {
        $this->cantidad = $value;
        $this->_setField('cantidad');
        return $this;
    }

    /**
     * @return array<mixed>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * @param array<mixed> $value
     */
    public function setItems(array $value): self
    {
        $this->items = $value;
        $this->_setField('items');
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
