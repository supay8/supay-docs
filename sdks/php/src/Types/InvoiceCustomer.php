<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class InvoiceCustomer extends JsonSerializableType
{
    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    private string $id;

    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    private string $name;

    /**
     * @var value-of<DocumentType> $documentType
     */
    #[JsonProperty('documentType')]
    private string $documentType;

    /**
     * @var string $documentNumber
     */
    #[JsonProperty('documentNumber')]
    private string $documentNumber;

    /**
     * @var ?string $complement
     */
    #[JsonProperty('complement')]
    private ?string $complement;

    /**
     * @var ?string $email
     */
    #[JsonProperty('email')]
    private ?string $email;

    /**
     * @param array{
     *   id: string,
     *   name: string,
     *   documentType: value-of<DocumentType>,
     *   documentNumber: string,
     *   complement?: ?string,
     *   email?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
        $this->documentType = $values['documentType'];
        $this->documentNumber = $values['documentNumber'];
        $this->complement = $values['complement'] ?? null;
        $this->email = $values['email'] ?? null;
    }

    /**
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * @param string $value
     */
    public function setId(string $value): self
    {
        $this->id = $value;
        $this->_setField('id');
        return $this;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $value
     */
    public function setName(string $value): self
    {
        $this->name = $value;
        $this->_setField('name');
        return $this;
    }

    /**
     * @return value-of<DocumentType>
     */
    public function getDocumentType(): string
    {
        return $this->documentType;
    }

    /**
     * @param value-of<DocumentType> $value
     */
    public function setDocumentType(string $value): self
    {
        $this->documentType = $value;
        $this->_setField('documentType');
        return $this;
    }

    /**
     * @return string
     */
    public function getDocumentNumber(): string
    {
        return $this->documentNumber;
    }

    /**
     * @param string $value
     */
    public function setDocumentNumber(string $value): self
    {
        $this->documentNumber = $value;
        $this->_setField('documentNumber');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getComplement(): ?string
    {
        return $this->complement;
    }

    /**
     * @param ?string $value
     */
    public function setComplement(?string $value = null): self
    {
        $this->complement = $value;
        $this->_setField('complement');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * @param ?string $value
     */
    public function setEmail(?string $value = null): self
    {
        $this->email = $value;
        $this->_setField('email');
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
