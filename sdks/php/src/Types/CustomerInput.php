<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

/**
 * Cliente de la factura. Envíalo completo en cada factura; Supay lo reconoce por su documento.
 */
class CustomerInput extends JsonSerializableType
{
    /**
     * @var ?value-of<DocumentType> $documentType
     */
    #[JsonProperty('documentType')]
    private ?string $documentType;

    /**
     * @var string $documentNumber Número del documento, como texto.
     */
    #[JsonProperty('documentNumber')]
    private string $documentNumber;

    /**
     * @var ?string $complement Complemento del CI, si tiene.
     */
    #[JsonProperty('complement')]
    private ?string $complement;

    /**
     * @var string $name Nombre o razón social.
     */
    #[JsonProperty('name')]
    private string $name;

    /**
     * @var ?string $email Correo del cliente (opcional).
     */
    #[JsonProperty('email')]
    private ?string $email;

    /**
     * @param array{
     *   documentNumber: string,
     *   name: string,
     *   documentType?: ?value-of<DocumentType>,
     *   complement?: ?string,
     *   email?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->documentType = $values['documentType'] ?? null;
        $this->documentNumber = $values['documentNumber'];
        $this->complement = $values['complement'] ?? null;
        $this->name = $values['name'];
        $this->email = $values['email'] ?? null;
    }

    /**
     * @return ?value-of<DocumentType>
     */
    public function getDocumentType(): ?string
    {
        return $this->documentType;
    }

    /**
     * @param ?value-of<DocumentType> $value
     */
    public function setDocumentType(?string $value = null): self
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
