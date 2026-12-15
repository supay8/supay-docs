<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class BatchResult extends JsonSerializableType
{
    /**
     * @var ?string $batchId
     */
    #[JsonProperty('batchId')]
    private ?string $batchId;

    /**
     * @var ?array<string> $invoiceIds
     */
    #[JsonProperty('invoiceIds'), ArrayType(['string'])]
    private ?array $invoiceIds;

    /**
     * @var ?value-of<BatchResultStatus> $status
     */
    #[JsonProperty('status')]
    private ?string $status;

    /**
     * @var ?FiscalPackageResult $response
     */
    #[JsonProperty('response')]
    private ?FiscalPackageResult $response;

    /**
     * @var ?string $error
     */
    #[JsonProperty('error')]
    private ?string $error;

    /**
     * @param array{
     *   batchId?: ?string,
     *   invoiceIds?: ?array<string>,
     *   status?: ?value-of<BatchResultStatus>,
     *   response?: ?FiscalPackageResult,
     *   error?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->batchId = $values['batchId'] ?? null;
        $this->invoiceIds = $values['invoiceIds'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->response = $values['response'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getBatchId(): ?string
    {
        return $this->batchId;
    }

    /**
     * @param ?string $value
     */
    public function setBatchId(?string $value = null): self
    {
        $this->batchId = $value;
        $this->_setField('batchId');
        return $this;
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

    /**
     * @return ?value-of<BatchResultStatus>
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @param ?value-of<BatchResultStatus> $value
     */
    public function setStatus(?string $value = null): self
    {
        $this->status = $value;
        $this->_setField('status');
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
