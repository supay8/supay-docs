<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class InvoiceItem extends JsonSerializableType
{
    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    private string $id;

    /**
     * @var string $code
     */
    #[JsonProperty('code')]
    private string $code;

    /**
     * @var string $description
     */
    #[JsonProperty('description')]
    private string $description;

    /**
     * @var ?string $codigoActividad
     */
    #[JsonProperty('codigoActividad')]
    private ?string $codigoActividad;

    /**
     * @var ?int $codigoProductoSin
     */
    #[JsonProperty('codigoProductoSin')]
    private ?int $codigoProductoSin;

    /**
     * @var ?int $unidadMedida
     */
    #[JsonProperty('unidadMedida')]
    private ?int $unidadMedida;

    /**
     * @var float $quantity
     */
    #[JsonProperty('quantity')]
    private float $quantity;

    /**
     * @var float $unitPrice
     */
    #[JsonProperty('unitPrice')]
    private float $unitPrice;

    /**
     * @var float $discount
     */
    #[JsonProperty('discount')]
    private float $discount;

    /**
     * @var float $subtotal
     */
    #[JsonProperty('subtotal')]
    private float $subtotal;

    /**
     * @var ?array<string, mixed> $sectorData
     */
    #[JsonProperty('sectorData'), ArrayType(['string' => 'mixed'])]
    private ?array $sectorData;

    /**
     * @param array{
     *   id: string,
     *   code: string,
     *   description: string,
     *   quantity: float,
     *   unitPrice: float,
     *   discount: float,
     *   subtotal: float,
     *   codigoActividad?: ?string,
     *   codigoProductoSin?: ?int,
     *   unidadMedida?: ?int,
     *   sectorData?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->code = $values['code'];
        $this->description = $values['description'];
        $this->codigoActividad = $values['codigoActividad'] ?? null;
        $this->codigoProductoSin = $values['codigoProductoSin'] ?? null;
        $this->unidadMedida = $values['unidadMedida'] ?? null;
        $this->quantity = $values['quantity'];
        $this->unitPrice = $values['unitPrice'];
        $this->discount = $values['discount'];
        $this->subtotal = $values['subtotal'];
        $this->sectorData = $values['sectorData'] ?? null;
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
    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * @param string $value
     */
    public function setCode(string $value): self
    {
        $this->code = $value;
        $this->_setField('code');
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
     * @return ?int
     */
    public function getCodigoProductoSin(): ?int
    {
        return $this->codigoProductoSin;
    }

    /**
     * @param ?int $value
     */
    public function setCodigoProductoSin(?int $value = null): self
    {
        $this->codigoProductoSin = $value;
        $this->_setField('codigoProductoSin');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getUnidadMedida(): ?int
    {
        return $this->unidadMedida;
    }

    /**
     * @param ?int $value
     */
    public function setUnidadMedida(?int $value = null): self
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
    public function getUnitPrice(): float
    {
        return $this->unitPrice;
    }

    /**
     * @param float $value
     */
    public function setUnitPrice(float $value): self
    {
        $this->unitPrice = $value;
        $this->_setField('unitPrice');
        return $this;
    }

    /**
     * @return float
     */
    public function getDiscount(): float
    {
        return $this->discount;
    }

    /**
     * @param float $value
     */
    public function setDiscount(float $value): self
    {
        $this->discount = $value;
        $this->_setField('discount');
        return $this;
    }

    /**
     * @return float
     */
    public function getSubtotal(): float
    {
        return $this->subtotal;
    }

    /**
     * @param float $value
     */
    public function setSubtotal(float $value): self
    {
        $this->subtotal = $value;
        $this->_setField('subtotal');
        return $this;
    }

    /**
     * @return ?array<string, mixed>
     */
    public function getSectorData(): ?array
    {
        return $this->sectorData;
    }

    /**
     * @param ?array<string, mixed> $value
     */
    public function setSectorData(?array $value = null): self
    {
        $this->sectorData = $value;
        $this->_setField('sectorData');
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
