<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class SignificantEventResult extends JsonSerializableType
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
     * @var ?FiscalEventResult $response
     */
    #[JsonProperty('response')]
    private ?FiscalEventResult $response;

    /**
     * @param array{
     *   company?: ?BatchCompany,
     *   pos?: ?BatchPointOfSale,
     *   response?: ?FiscalEventResult,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->company = $values['company'] ?? null;
        $this->pos = $values['pos'] ?? null;
        $this->response = $values['response'] ?? null;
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
     * @return ?FiscalEventResult
     */
    public function getResponse(): ?FiscalEventResult
    {
        return $this->response;
    }

    /**
     * @param ?FiscalEventResult $value
     */
    public function setResponse(?FiscalEventResult $value = null): self
    {
        $this->response = $value;
        $this->_setField('response');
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
