<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class FiscalPackageResult extends JsonSerializableType
{
    /**
     * @var ?bool $transaccion
     */
    #[JsonProperty('transaccion')]
    private ?bool $transaccion;

    /**
     * @var ?int $codigoEstado
     */
    #[JsonProperty('codigoEstado')]
    private ?int $codigoEstado;

    /**
     * @var ?string $codigoRecepcion
     */
    #[JsonProperty('codigoRecepcion')]
    private ?string $codigoRecepcion;

    /**
     * @var ?array<FiscalMessage> $mensajes
     */
    #[JsonProperty('mensajes'), ArrayType([FiscalMessage::class])]
    private ?array $mensajes;

    /**
     * @var ?string $archivo
     */
    #[JsonProperty('archivo')]
    private ?string $archivo;

    /**
     * @var ?string $hashArchivo
     */
    #[JsonProperty('hashArchivo')]
    private ?string $hashArchivo;

    /**
     * @var ?int $cantidadFacturas
     */
    #[JsonProperty('cantidadFacturas')]
    private ?int $cantidadFacturas;

    /**
     * @var ?array<string> $cufs
     */
    #[JsonProperty('cufs'), ArrayType(['string'])]
    private ?array $cufs;

    /**
     * @param array{
     *   transaccion?: ?bool,
     *   codigoEstado?: ?int,
     *   codigoRecepcion?: ?string,
     *   mensajes?: ?array<FiscalMessage>,
     *   archivo?: ?string,
     *   hashArchivo?: ?string,
     *   cantidadFacturas?: ?int,
     *   cufs?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->transaccion = $values['transaccion'] ?? null;
        $this->codigoEstado = $values['codigoEstado'] ?? null;
        $this->codigoRecepcion = $values['codigoRecepcion'] ?? null;
        $this->mensajes = $values['mensajes'] ?? null;
        $this->archivo = $values['archivo'] ?? null;
        $this->hashArchivo = $values['hashArchivo'] ?? null;
        $this->cantidadFacturas = $values['cantidadFacturas'] ?? null;
        $this->cufs = $values['cufs'] ?? null;
    }

    /**
     * @return ?bool
     */
    public function getTransaccion(): ?bool
    {
        return $this->transaccion;
    }

    /**
     * @param ?bool $value
     */
    public function setTransaccion(?bool $value = null): self
    {
        $this->transaccion = $value;
        $this->_setField('transaccion');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getCodigoEstado(): ?int
    {
        return $this->codigoEstado;
    }

    /**
     * @param ?int $value
     */
    public function setCodigoEstado(?int $value = null): self
    {
        $this->codigoEstado = $value;
        $this->_setField('codigoEstado');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getCodigoRecepcion(): ?string
    {
        return $this->codigoRecepcion;
    }

    /**
     * @param ?string $value
     */
    public function setCodigoRecepcion(?string $value = null): self
    {
        $this->codigoRecepcion = $value;
        $this->_setField('codigoRecepcion');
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
     * @return ?string
     */
    public function getArchivo(): ?string
    {
        return $this->archivo;
    }

    /**
     * @param ?string $value
     */
    public function setArchivo(?string $value = null): self
    {
        $this->archivo = $value;
        $this->_setField('archivo');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getHashArchivo(): ?string
    {
        return $this->hashArchivo;
    }

    /**
     * @param ?string $value
     */
    public function setHashArchivo(?string $value = null): self
    {
        $this->hashArchivo = $value;
        $this->_setField('hashArchivo');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getCantidadFacturas(): ?int
    {
        return $this->cantidadFacturas;
    }

    /**
     * @param ?int $value
     */
    public function setCantidadFacturas(?int $value = null): self
    {
        $this->cantidadFacturas = $value;
        $this->_setField('cantidadFacturas');
        return $this;
    }

    /**
     * @return ?array<string>
     */
    public function getCufs(): ?array
    {
        return $this->cufs;
    }

    /**
     * @param ?array<string> $value
     */
    public function setCufs(?array $value = null): self
    {
        $this->cufs = $value;
        $this->_setField('cufs');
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
