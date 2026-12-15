<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class PackageResult extends JsonSerializableType
{
    /**
     * @var ?BatchCompany $company
     */
    #[JsonProperty('company')]
    private ?BatchCompany $company;

    /**
     * @var ?BatchPointOfSale $pos
     */
    #[JsonProperty('pos')]
    private ?BatchPointOfSale $pos;

    /**
     * @var ?FiscalPackageResult $response
     */
    #[JsonProperty('response')]
    private ?FiscalPackageResult $response;

    /**
     * @var ?array<BatchResult> $batches
     */
    #[JsonProperty('batches'), ArrayType([BatchResult::class])]
    private ?array $batches;

    /**
     * @param array{
     *   company?: ?BatchCompany,
     *   pos?: ?BatchPointOfSale,
     *   response?: ?FiscalPackageResult,
     *   batches?: ?array<BatchResult>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->company = $values['company'] ?? null;
        $this->pos = $values['pos'] ?? null;
        $this->response = $values['response'] ?? null;
        $this->batches = $values['batches'] ?? null;
    }

    /**
     * @return ?BatchCompany
     */
    public function getCompany(): ?BatchCompany
    {
        return $this->company;
    }

    /**
     * @param ?BatchCompany $value
     */
    public function setCompany(?BatchCompany $value = null): self
    {
        $this->company = $value;
        $this->_setField('company');
        return $this;
    }

    /**
     * @return ?BatchPointOfSale
     */
    public function getPos(): ?BatchPointOfSale
    {
        return $this->pos;
    }

    /**
     * @param ?BatchPointOfSale $value
     */
    public function setPos(?BatchPointOfSale $value = null): self
    {
        $this->pos = $value;
        $this->_setField('pos');
        return $this;
    }

    /**
     * @return ?FiscalPackageResult
     */
    public function getResponse(): ?FiscalPackageResult
    {
        return $this->response;
    }

    /**
     * @param ?FiscalPackageResult $value
     */
    public function setResponse(?FiscalPackageResult $value = null): self
    {
        $this->response = $value;
        $this->_setField('response');
        return $this;
    }

    /**
     * @return ?array<BatchResult>
     */
    public function getBatches(): ?array
    {
        return $this->batches;
    }

    /**
     * @param ?array<BatchResult> $value
     */
    public function setBatches(?array $value = null): self
    {
        $this->batches = $value;
        $this->_setField('batches');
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
