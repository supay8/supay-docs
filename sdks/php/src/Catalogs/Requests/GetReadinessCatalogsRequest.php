<?php

namespace Supay\Catalogs\Requests;

use Supay\Core\Json\JsonSerializableType;

class GetReadinessCatalogsRequest extends JsonSerializableType
{
    /**
     * @var ?string $posId
     */
    private ?string $posId;

    /**
     * @param array{
     *   posId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->posId = $values['posId'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getPosId(): ?string
    {
        return $this->posId;
    }

    /**
     * @param ?string $value
     */
    public function setPosId(?string $value = null): self
    {
        $this->posId = $value;
        $this->_setField('posId');
        return $this;
    }
}
