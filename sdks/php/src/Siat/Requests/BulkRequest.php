<?php

namespace Supay\Siat\Requests;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class BulkRequest extends JsonSerializableType
{
    /**
     * @var ?array<string> $invoiceIds Si se omite, se envían las facturas PENDING del POS (emisión masiva sector 30).
     */
    #[JsonProperty('invoiceIds'), ArrayType(['string'])]
    private ?array $invoiceIds;

    /**
     * @param array{
     *   invoiceIds?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->invoiceIds = $values['invoiceIds'] ?? null;
    }

    /**
     * @return ?array<string>
     */
    public function getInvoiceIds(): ?array
    {
        return $this->invoiceIds;
    }

    /**
     * @param ?array<string> $value
     */
    public function setInvoiceIds(?array $value = null): self
    {
        $this->invoiceIds = $value;
        $this->_setField('invoiceIds');
        return $this;
    }
}
