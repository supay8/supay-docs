<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

/**
 * Forma de pago. Si se omite, efectivo en bolivianos (1, 1, 1). Si se envía, incluye los tres campos.
 */
class PaymentInput extends JsonSerializableType
{
    /**
     * @var int $methodCode Código de método de pago (catálogo `metodosPago`).
     */
    #[JsonProperty('methodCode')]
    private int $methodCode;

    /**
     * @var int $currencyCode Código de moneda (catálogo `tiposMoneda`).
     */
    #[JsonProperty('currencyCode')]
    private int $currencyCode;

    /**
     * @var float $exchangeRate Tipo de cambio a bolivianos.
     */
    #[JsonProperty('exchangeRate')]
    private float $exchangeRate;

    /**
     * @param array{
     *   methodCode: int,
     *   currencyCode: int,
     *   exchangeRate: float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->methodCode = $values['methodCode'];
        $this->currencyCode = $values['currencyCode'];
        $this->exchangeRate = $values['exchangeRate'];
    }

    /**
     * @return int
     */
    public function getMethodCode(): int
    {
        return $this->methodCode;
    }

    /**
     * @param int $value
     */
    public function setMethodCode(int $value): self
    {
        $this->methodCode = $value;
        $this->_setField('methodCode');
        return $this;
    }

    /**
     * @return int
     */
    public function getCurrencyCode(): int
    {
        return $this->currencyCode;
    }

    /**
     * @param int $value
     */
    public function setCurrencyCode(int $value): self
    {
        $this->currencyCode = $value;
        $this->_setField('currencyCode');
        return $this;
    }

    /**
     * @return float
     */
    public function getExchangeRate(): float
    {
        return $this->exchangeRate;
    }

    /**
     * @param float $value
     */
    public function setExchangeRate(float $value): self
    {
        $this->exchangeRate = $value;
        $this->_setField('exchangeRate');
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
