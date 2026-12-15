<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use DateTime;
use Supay\Core\Types\Date;

class CatalogSyncState extends JsonSerializableType
{
    /**
     * @var ?string $companyId
     */
    #[JsonProperty('companyId')]
    private ?string $companyId;

    /**
     * @var ?string $posId
     */
    #[JsonProperty('posId')]
    private ?string $posId;

    /**
     * @var ?string $operation
     */
    #[JsonProperty('operation')]
    private ?string $operation;

    /**
     * @var ?value-of<CatalogSyncStateStatus> $status
     */
    #[JsonProperty('status')]
    private ?string $status;

    /**
     * @var ?int $rowsSaved
     */
    #[JsonProperty('rowsSaved')]
    private ?int $rowsSaved;

    /**
     * @var ?DateTime $syncedAt
     */
    #[JsonProperty('syncedAt'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $syncedAt;

    /**
     * @var ?string $error
     */
    #[JsonProperty('error')]
    private ?string $error;

    /**
     * @param array{
     *   companyId?: ?string,
     *   posId?: ?string,
     *   operation?: ?string,
     *   status?: ?value-of<CatalogSyncStateStatus>,
     *   rowsSaved?: ?int,
     *   syncedAt?: ?DateTime,
     *   error?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->companyId = $values['companyId'] ?? null;
        $this->posId = $values['posId'] ?? null;
        $this->operation = $values['operation'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->rowsSaved = $values['rowsSaved'] ?? null;
        $this->syncedAt = $values['syncedAt'] ?? null;
        $this->error = $values['error'] ?? null;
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

    /**
     * @return ?value-of<CatalogSyncStateStatus>
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @param ?value-of<CatalogSyncStateStatus> $value
     */
    public function setStatus(?string $value = null): self
    {
        $this->status = $value;
        $this->_setField('status');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getRowsSaved(): ?int
    {
        return $this->rowsSaved;
    }

    /**
     * @param ?int $value
     */
    public function setRowsSaved(?int $value = null): self
    {
        $this->rowsSaved = $value;
        $this->_setField('rowsSaved');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getSyncedAt(): ?DateTime
    {
        return $this->syncedAt;
    }

    /**
     * @param ?DateTime $value
     */
    public function setSyncedAt(?DateTime $value = null): self
    {
        $this->syncedAt = $value;
        $this->_setField('syncedAt');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getError(): ?string
    {
        return $this->error;
    }

    /**
     * @param ?string $value
     */
    public function setError(?string $value = null): self
    {
        $this->error = $value;
        $this->_setField('error');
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
