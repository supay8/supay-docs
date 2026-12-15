<?php

namespace Supay\Invoices\Requests;

use Supay\Core\Json\JsonSerializableType;

class GetSiatStatusInvoicesRequest extends JsonSerializableType
{
    /**
     * @var ?string $include Datos extra separados por coma: `xml`, `company`, `pos`, `cufd`, `archivo` o `all`.
     */
    private ?string $include;

    /**
     * @param array{
     *   include?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->include = $values['include'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getInclude(): ?string
    {
        return $this->include;
    }

    /**
     * @param ?string $value
     */
    public function setInclude(?string $value = null): self
    {
        $this->include = $value;
        $this->_setField('include');
        return $this;
    }
}
