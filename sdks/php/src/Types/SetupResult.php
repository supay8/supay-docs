<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class SetupResult extends JsonSerializableType
{
    /**
     * @var ?string $requestId
     */
    #[JsonProperty('requestId')]
    private ?string $requestId;

    /**
     * @var ?CuisResponse $cuis
     */
    #[JsonProperty('cuis')]
    private ?CuisResponse $cuis;

    /**
     * @var ?CufdRecord $cufd
     */
    #[JsonProperty('cufd')]
    private ?CufdRecord $cufd;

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
     *   cuis?: ?CuisResponse,
     *   cufd?: ?CufdRecord,
     *   operations?: ?array<SyncOperationResult>,
     *   errors?: ?array<SyncOperationError>,
     *   readiness?: ?CatalogReadiness,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->requestId = $values['requestId'] ?? null;
        $this->cuis = $values['cuis'] ?? null;
        $this->cufd = $values['cufd'] ?? null;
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
     * @return ?CuisResponse
     */
    public function getCuis(): ?CuisResponse
    {
        return $this->cuis;
    }

    /**
     * @param ?CuisResponse $value
     */
    public function setCuis(?CuisResponse $value = null): self
    {
        $this->cuis = $value;
        $this->_setField('cuis');
        return $this;
    }

    /**
     * @return ?CufdRecord
     */
    public function getCufd(): ?CufdRecord
    {
        return $this->cufd;
    }

    /**
     * @param ?CufdRecord $value
     */
    public function setCufd(?CufdRecord $value = null): self
    {
        $this->cufd = $value;
        $this->_setField('cufd');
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
