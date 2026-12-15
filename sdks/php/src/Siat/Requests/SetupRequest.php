<?php

namespace Supay\Siat\Requests;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class SetupRequest extends JsonSerializableType
{
    /**
     * @var string $posId
     */
    #[JsonProperty('posId')]
    private string $posId;

    /**
     * @param array{
     *   posId: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->posId = $values['posId'];
    }

    /**
     * @return string
     */
    public function getPosId(): string
    {
        return $this->posId;
    }

    /**
     * @param string $value
     */
    public function setPosId(string $value): self
    {
        $this->posId = $value;
        $this->_setField('posId');
        return $this;
    }
}
