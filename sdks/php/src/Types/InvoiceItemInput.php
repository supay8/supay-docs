<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

/**
 * Una línea de la factura.
 */
class InvoiceItemInput extends JsonSerializableType
{
    /**
     * @var string $sku Tu código interno del producto.
     */
    #[JsonProperty('sku')]
    private string $sku;

    /**
     * @var string $description Texto que aparece en la factura.
     */
    #[JsonProperty('description')]
    private string $description;

    /**
     * @var ?string $codigoActividad Actividad económica (catálogo SIAT). Se puede omitir si la empresa tiene actividad principal.
     */
    #[JsonProperty('codigoActividad')]
    private ?string $codigoActividad;

    /**
     * @var int $codigoProductoSin Código del producto en el catálogo SIAT (`catalogs.searchProducts`).
     */
    #[JsonProperty('codigoProductoSin')]
    private int $codigoProductoSin;

    /**
     * @var int $unidadMedida Código de unidad de medida del SIAT, por ejemplo 58 (unidad).
     */
    #[JsonProperty('unidadMedida')]
    private int $unidadMedida;

    /**
     * @var float $quantity Cantidad, mayor a 0.
     */
    #[JsonProperty('quantity')]
    private float $quantity;

    /**
     * @var float $price Precio unitario.
     */
    #[JsonProperty('price')]
    private float $price;

    /**
     * @var ?float $discount Descuento de la línea.
     */
    #[JsonProperty('discount')]
    private ?float $discount;

    /**
     * @var ?array<string, mixed> $data Campos extra del sector para esta línea (ver `invoices.listSectors`).
     */
    #[JsonProperty('data'), ArrayType(['string' => 'mixed'])]
    private ?array $data;

    /**
     * @param array{
     *   sku: string,
     *   description: string,
     *   codigoProductoSin: int,
     *   unidadMedida: int,
     *   quantity: float,
     *   price: float,
     *   codigoActividad?: ?string,
     *   discount?: ?float,
     *   data?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->sku = $values['sku'];
        $this->description = $values['description'];
        $this->codigoActividad = $values['codigoActividad'] ?? null;
        $this->codigoProductoSin = $values['codigoProductoSin'];
        $this->unidadMedida = $values['unidadMedida'];
        $this->quantity = $values['quantity'];
        $this->price = $values['price'];
        $this->discount = $values['discount'] ?? null;
        $this->data = $values['data'] ?? null;
    }

    /**
     * @return string
     */
    public function getSku(): string
    {
        return $this->sku;
    }

    /**
     * @param string $value
     */
    public function setSku(string $value): self
    {
        $this->sku = $value;
        $this->_setField('sku');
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
     * @return ?string
     */
    public function getCodigoActividad(): ?string
    {
        return $this->codigoActividad;
    }

    /**
     * @param ?string $value
     */
    public function setCodigoActividad(?string $value = null): self
    {
        $this->codigoActividad = $value;
        $this->_setField('codigoActividad');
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
     * @return int
     */
    public function getUnidadMedida(): int
    {
        return $this->unidadMedida;
    }

    /**
     * @param int $value
     */
    public function setUnidadMedida(int $value): self
    {
        $this->unidadMedida = $value;
        $this->_setField('unidadMedida');
        return $this;
    }

    /**
     * @return float
     */
    public function getQuantity(): float
    {
        return $this->quantity;
    }

    /**
     * @param float $value
     */
    public function setQuantity(float $value): self
    {
        $this->quantity = $value;
        $this->_setField('quantity');
        return $this;
    }

    /**
     * @return float
     */
    public function getPrice(): float
    {
        return $this->price;
    }

    /**
     * @param float $value
     */
    public function setPrice(float $value): self
    {
        $this->price = $value;
        $this->_setField('price');
        return $this;
    }

    /**
     * @return ?float
     */
    public function getDiscount(): ?float
    {
        return $this->discount;
    }

    /**
     * @param ?float $value
     */
    public function setDiscount(?float $value = null): self
    {
        $this->discount = $value;
        $this->_setField('discount');
        return $this;
    }

    /**
     * @return ?array<string, mixed>
     */
    public function getData(): ?array
    {
        return $this->data;
    }

    /**
     * @param ?array<string, mixed> $value
     */
    public function setData(?array $value = null): self
    {
        $this->data = $value;
        $this->_setField('data');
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
