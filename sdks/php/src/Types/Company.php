<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use DateTime;
use Supay\Core\Types\Date;

class Company extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    private ?string $id;

    /**
     * @var ?string $nit
     */
    #[JsonProperty('nit')]
    private ?string $nit;

    /**
     * @var ?string $businessName
     */
    #[JsonProperty('businessName')]
    private ?string $businessName;

    /**
     * @var ?value-of<CompanyAmbiente> $ambiente
     */
    #[JsonProperty('ambiente')]
    private ?string $ambiente;

    /**
     * @var ?int $modalidad
     */
    #[JsonProperty('modalidad')]
    private ?int $modalidad;

    /**
     * @var ?string $municipio
     */
    #[JsonProperty('municipio')]
    private ?string $municipio;

    /**
     * @var ?string $direccion
     */
    #[JsonProperty('direccion')]
    private ?string $direccion;

    /**
     * @var ?string $telefono
     */
    #[JsonProperty('telefono')]
    private ?string $telefono;

    /**
     * @var ?string $codigoActividad
     */
    #[JsonProperty('codigoActividad')]
    private ?string $codigoActividad;

    /**
     * @var ?string $piePagina
     */
    #[JsonProperty('piePagina')]
    private ?string $piePagina;

    /**
     * @var ?string $usuarioSiat
     */
    #[JsonProperty('usuarioSiat')]
    private ?string $usuarioSiat;

    /**
     * @var ?string $certificateWebhookUrl
     */
    #[JsonProperty('certificateWebhookUrl')]
    private ?string $certificateWebhookUrl;

    /**
     * @var ?bool $invoiceEmailEnabled
     */
    #[JsonProperty('invoiceEmailEnabled')]
    private ?bool $invoiceEmailEnabled;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $createdAt;

    /**
     * @var ?DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $updatedAt;

    /**
     * @param array{
     *   id?: ?string,
     *   nit?: ?string,
     *   businessName?: ?string,
     *   ambiente?: ?value-of<CompanyAmbiente>,
     *   modalidad?: ?int,
     *   municipio?: ?string,
     *   direccion?: ?string,
     *   telefono?: ?string,
     *   codigoActividad?: ?string,
     *   piePagina?: ?string,
     *   usuarioSiat?: ?string,
     *   certificateWebhookUrl?: ?string,
     *   invoiceEmailEnabled?: ?bool,
     *   createdAt?: ?DateTime,
     *   updatedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->nit = $values['nit'] ?? null;
        $this->businessName = $values['businessName'] ?? null;
        $this->ambiente = $values['ambiente'] ?? null;
        $this->modalidad = $values['modalidad'] ?? null;
        $this->municipio = $values['municipio'] ?? null;
        $this->direccion = $values['direccion'] ?? null;
        $this->telefono = $values['telefono'] ?? null;
        $this->codigoActividad = $values['codigoActividad'] ?? null;
        $this->piePagina = $values['piePagina'] ?? null;
        $this->usuarioSiat = $values['usuarioSiat'] ?? null;
        $this->certificateWebhookUrl = $values['certificateWebhookUrl'] ?? null;
        $this->invoiceEmailEnabled = $values['invoiceEmailEnabled'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param ?string $value
     */
    public function setId(?string $value = null): self
    {
        $this->id = $value;
        $this->_setField('id');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getNit(): ?string
    {
        return $this->nit;
    }

    /**
     * @param ?string $value
     */
    public function setNit(?string $value = null): self
    {
        $this->nit = $value;
        $this->_setField('nit');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getBusinessName(): ?string
    {
        return $this->businessName;
    }

    /**
     * @param ?string $value
     */
    public function setBusinessName(?string $value = null): self
    {
        $this->businessName = $value;
        $this->_setField('businessName');
        return $this;
    }

    /**
     * @return ?value-of<CompanyAmbiente>
     */
    public function getAmbiente(): ?string
    {
        return $this->ambiente;
    }

    /**
     * @param ?value-of<CompanyAmbiente> $value
     */
    public function setAmbiente(?string $value = null): self
    {
        $this->ambiente = $value;
        $this->_setField('ambiente');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getModalidad(): ?int
    {
        return $this->modalidad;
    }

    /**
     * @param ?int $value
     */
    public function setModalidad(?int $value = null): self
    {
        $this->modalidad = $value;
        $this->_setField('modalidad');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getMunicipio(): ?string
    {
        return $this->municipio;
    }

    /**
     * @param ?string $value
     */
    public function setMunicipio(?string $value = null): self
    {
        $this->municipio = $value;
        $this->_setField('municipio');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getDireccion(): ?string
    {
        return $this->direccion;
    }

    /**
     * @param ?string $value
     */
    public function setDireccion(?string $value = null): self
    {
        $this->direccion = $value;
        $this->_setField('direccion');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getTelefono(): ?string
    {
        return $this->telefono;
    }

    /**
     * @param ?string $value
     */
    public function setTelefono(?string $value = null): self
    {
        $this->telefono = $value;
        $this->_setField('telefono');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getCodigoActividad(): ?string
    {
        return $this->codigoActividad;
    }

    /**
     * @param ?string $value
     */
    public function setCodigoActividad(?string $value = null): self
    {
        $this->codigoActividad = $value;
        $this->_setField('codigoActividad');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getPiePagina(): ?string
    {
        return $this->piePagina;
    }

    /**
     * @param ?string $value
     */
    public function setPiePagina(?string $value = null): self
    {
        $this->piePagina = $value;
        $this->_setField('piePagina');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getUsuarioSiat(): ?string
    {
        return $this->usuarioSiat;
    }

    /**
     * @param ?string $value
     */
    public function setUsuarioSiat(?string $value = null): self
    {
        $this->usuarioSiat = $value;
        $this->_setField('usuarioSiat');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getCertificateWebhookUrl(): ?string
    {
        return $this->certificateWebhookUrl;
    }

    /**
     * @param ?string $value
     */
    public function setCertificateWebhookUrl(?string $value = null): self
    {
        $this->certificateWebhookUrl = $value;
        $this->_setField('certificateWebhookUrl');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getInvoiceEmailEnabled(): ?bool
    {
        return $this->invoiceEmailEnabled;
    }

    /**
     * @param ?bool $value
     */
    public function setInvoiceEmailEnabled(?bool $value = null): self
    {
        $this->invoiceEmailEnabled = $value;
        $this->_setField('invoiceEmailEnabled');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    /**
     * @param ?DateTime $value
     */
    public function setCreatedAt(?DateTime $value = null): self
    {
        $this->createdAt = $value;
        $this->_setField('createdAt');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    /**
     * @param ?DateTime $value
     */
    public function setUpdatedAt(?DateTime $value = null): self
    {
        $this->updatedAt = $value;
        $this->_setField('updatedAt');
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
