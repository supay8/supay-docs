<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class BatchPointOfSale extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    private ?string $id;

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
     * @var ?string $description
     */
    #[JsonProperty('description')]
    private ?string $description;

    /**
     * @param array{
     *   id?: ?string,
     *   codigoSucursal?: ?int,
     *   codigoPuntoVenta?: ?int,
     *   description?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->codigoSucursal = $values['codigoSucursal'] ?? null;
        $this->codigoPuntoVenta = $values['codigoPuntoVenta'] ?? null;
        $this->description = $values['description'] ?? null;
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
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
