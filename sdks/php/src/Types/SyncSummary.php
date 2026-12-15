<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class SyncSummary extends JsonSerializableType
{
    /**
     * @var ?string $requestId
     */
    #[JsonProperty('requestId')]
    private ?string $requestId;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    private ?bool $success;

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
     * @var ?array<SyncOperationResult> $operations
     */
    #[JsonProperty('operations'), ArrayType([SyncOperationResult::class])]
    private ?array $operations;

    /**
     * @var ?array<SyncOperationError> $errors
     */
    #[JsonProperty('errors'), ArrayType([SyncOperationError::class])]
    private ?array $errors;

    /**
     * @var ?CatalogReadiness $readiness
     */
    #[JsonProperty('readiness')]
    private ?CatalogReadiness $readiness;

    /**
     * @param array{
     *   requestId?: ?string,
     *   success?: ?bool,
     *   companyId?: ?string,
     *   posId?: ?string,
     *   operations?: ?array<SyncOperationResult>,
     *   errors?: ?array<SyncOperationError>,
     *   readiness?: ?CatalogReadiness,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->requestId = $values['requestId'] ?? null;
        $this->success = $values['success'] ?? null;
        $this->companyId = $values['companyId'] ?? null;
        $this->posId = $values['posId'] ?? null;
        $this->operations = $values['operations'] ?? null;
        $this->errors = $values['errors'] ?? null;
        $this->readiness = $values['readiness'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getRequestId(): ?string
    {
        return $this->requestId;
    }

    /**
     * @param ?string $value
     */
    public function setRequestId(?string $value = null): self
    {
        $this->requestId = $value;
        $this->_setField('requestId');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getSuccess(): ?bool
    {
        return $this->success;
    }

    /**
     * @param ?bool $value
     */
    public function setSuccess(?bool $value = null): self
    {
        $this->success = $value;
        $this->_setField('success');
        return $this;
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
     * @return ?array<SyncOperationResult>
     */
    public function getOperations(): ?array
    {
        return $this->operations;
    }

    /**
     * @param ?array<SyncOperationResult> $value
     */
    public function setOperations(?array $value = null): self
    {
        $this->operations = $value;
        $this->_setField('operations');
        return $this;
    }

    /**
     * @return ?array<SyncOperationError>
     */
    public function getErrors(): ?array
    {
        return $this->errors;
    }

    /**
     * @param ?array<SyncOperationError> $value
     */
    public function setErrors(?array $value = null): self
    {
        $this->errors = $value;
        $this->_setField('errors');
        return $this;
    }

    /**
     * @return ?CatalogReadiness
     */
    public function getReadiness(): ?CatalogReadiness
    {
        return $this->readiness;
    }

    /**
     * @param ?CatalogReadiness $value
     */
    public function setReadiness(?CatalogReadiness $value = null): self
    {
        $this->readiness = $value;
        $this->_setField('readiness');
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
