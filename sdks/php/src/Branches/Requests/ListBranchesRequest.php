<?php

namespace Supay\Branches\Requests;

use Supay\Core\Json\JsonSerializableType;

class ListBranchesRequest extends JsonSerializableType
{
    /**
     * @var ?string $companyId
     */
    private ?string $companyId;

    /**
     * @param array{
     *   companyId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->companyId = $values['companyId'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getCompanyId(): ?string
    {
        return $this->companyId;
    }

    /**
     * @param ?string $value
     */
    public function setCompanyId(?string $value = null): self
    {
        $this->companyId = $value;
        $this->_setField('companyId');
        return $this;
    }
}
