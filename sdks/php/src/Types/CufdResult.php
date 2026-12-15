<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use DateTime;
use Supay\Core\Types\Date;
use Supay\Core\Types\ArrayType;

/**
 * Respuesta de POST /v1/siat/cufd. `fechaVigencia` es RFC3339.
 */
class CufdResult extends JsonSerializableType
{
    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    private bool $success;

    /**
     * @var string $cufd
     */
    #[JsonProperty('cufd')]
    private string $cufd;

    /**
     * @var DateTime $fechaVigencia
     */
    #[JsonProperty('fechaVigencia'), Date(Date::TYPE_DATETIME)]
    private DateTime $fechaVigencia;

    /**
     * @var string $codigoControl
     */
    #[JsonProperty('codigoControl')]
    private string $codigoControl;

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
     * @var ?array<FiscalMessage> $mensajes
     */
    #[JsonProperty('mensajes'), ArrayType([FiscalMessage::class])]
    private ?array $mensajes;

    /**
     * @param array{
     *   success: bool,
     *   cufd: string,
     *   fechaVigencia: DateTime,
     *   codigoControl: string,
     *   direccion?: ?string,
     *   codigoQr?: ?string,
     *   mensajes?: ?array<FiscalMessage>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->success = $values['success'];
        $this->cufd = $values['cufd'];
        $this->fechaVigencia = $values['fechaVigencia'];
        $this->codigoControl = $values['codigoControl'];
        $this->direccion = $values['direccion'] ?? null;
        $this->codigoQr = $values['codigoQr'] ?? null;
        $this->mensajes = $values['mensajes'] ?? null;
    }

    /**
     * @return bool
     */
    public function getSuccess(): bool
    {
        return $this->success;
    }

    /**
     * @param bool $value
     */
    public function setSuccess(bool $value): self
    {
        $this->success = $value;
        $this->_setField('success');
        return $this;
    }

    /**
     * @return string
     */
    public function getCufd(): string
    {
        return $this->cufd;
    }

    /**
     * @param string $value
     */
    public function setCufd(string $value): self
    {
        $this->cufd = $value;
        $this->_setField('cufd');
        return $this;
    }

    /**
     * @return DateTime
     */
    public function getFechaVigencia(): DateTime
    {
        return $this->fechaVigencia;
    }

    /**
     * @param DateTime $value
     */
    public function setFechaVigencia(DateTime $value): self
    {
        $this->fechaVigencia = $value;
        $this->_setField('fechaVigencia');
        return $this;
    }

    /**
     * @return string
     */
    public function getCodigoControl(): string
    {
        return $this->codigoControl;
    }

    /**
     * @param string $value
     */
    public function setCodigoControl(string $value): self
    {
        $this->codigoControl = $value;
        $this->_setField('codigoControl');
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
     * @return ?array<FiscalMessage>
     */
    public function getMensajes(): ?array
    {
        return $this->mensajes;
    }

    /**
     * @param ?array<FiscalMessage> $value
     */
    public function setMensajes(?array $value = null): self
    {
        $this->mensajes = $value;
        $this->_setField('mensajes');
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
