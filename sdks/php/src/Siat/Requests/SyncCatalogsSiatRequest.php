<?php

namespace Supay\Siat\Requests;

use Supay\Core\Json\JsonSerializableType;

class SyncCatalogsSiatRequest extends JsonSerializableType
{
    /**
     * @var ?string $operation Sincroniza solo esta operación. Si se omite, sincroniza todo.
     */
    private ?string $operation;

    /**
     * @param array{
     *   operation?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->operation = $values['operation'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getOperation(): ?string
    {
        return $this->operation;
    }

    /**
     * @param ?string $value
     */
    public function setOperation(?string $value = null): self
    {
        $this->operation = $value;
        $this->_setField('operation');
        return $this;
    }
}
