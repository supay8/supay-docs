<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use DateTime;
use Supay\Core\Types\Date;

class CufdRecord extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    private ?string $id;

    /**
     * @var ?string $posId
     */
    #[JsonProperty('posId')]
    private ?string $posId;

    /**
     * @var ?string $cufd
     */
    #[JsonProperty('cufd')]
    private ?string $cufd;

    /**
     * @var ?string $controlCode
     */
    #[JsonProperty('controlCode')]
    private ?string $controlCode;

    /**
     * @var ?string $direccion
     */
    #[JsonProperty('direccion')]
    private ?string $direccion;

    /**
     * @var ?string $codigoQr
     */
    #[JsonProperty('codigoQr')]
    private ?string $codigoQr;

    /**
     * @var ?DateTime $validFrom
     */
    #[JsonProperty('validFrom'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $validFrom;

    /**
     * @var ?DateTime $validTo
     */
    #[JsonProperty('validTo'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $validTo;

    /**
     * @var ?bool $active
     */
    #[JsonProperty('active')]
    private ?bool $active;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $createdAt;

    /**
     * @param array{
     *   id?: ?string,
     *   posId?: ?string,
     *   cufd?: ?string,
     *   controlCode?: ?string,
     *   direccion?: ?string,
     *   codigoQr?: ?string,
     *   validFrom?: ?DateTime,
     *   validTo?: ?DateTime,
     *   active?: ?bool,
     *   createdAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->posId = $values['posId'] ?? null;
        $this->cufd = $values['cufd'] ?? null;
        $this->controlCode = $values['controlCode'] ?? null;
        $this->direccion = $values['direccion'] ?? null;
        $this->codigoQr = $values['codigoQr'] ?? null;
        $this->validFrom = $values['validFrom'] ?? null;
        $this->validTo = $values['validTo'] ?? null;
        $this->active = $values['active'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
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
    public function getCufd(): ?string
    {
        return $this->cufd;
    }

    /**
     * @param ?string $value
     */
    public function setCufd(?string $value = null): self
    {
        $this->cufd = $value;
        $this->_setField('cufd');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getControlCode(): ?string
    {
        return $this->controlCode;
    }

    /**
     * @param ?string $value
     */
    public function setControlCode(?string $value = null): self
    {
        $this->controlCode = $value;
        $this->_setField('controlCode');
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
    public function getCodigoQr(): ?string
    {
        return $this->codigoQr;
    }

    /**
     * @param ?string $value
     */
    public function setCodigoQr(?string $value = null): self
    {
        $this->codigoQr = $value;
        $this->_setField('codigoQr');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getValidFrom(): ?DateTime
    {
        return $this->validFrom;
    }

    /**
     * @param ?DateTime $value
     */
    public function setValidFrom(?DateTime $value = null): self
    {
        $this->validFrom = $value;
        $this->_setField('validFrom');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getValidTo(): ?DateTime
    {
        return $this->validTo;
    }

    /**
     * @param ?DateTime $value
     */
    public function setValidTo(?DateTime $value = null): self
    {
        $this->validTo = $value;
        $this->_setField('validTo');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getActive(): ?bool
    {
        return $this->active;
    }

    /**
     * @param ?bool $value
     */
    public function setActive(?bool $value = null): self
    {
        $this->active = $value;
        $this->_setField('active');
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
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
