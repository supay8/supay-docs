<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class DocumentoSectorItem extends JsonSerializableType
{
    /**
     * @var string $codigoActividad
     */
    #[JsonProperty('codigoActividad')]
    private string $codigoActividad;

    /**
     * @var int $codigoDocumentoSector
     */
    #[JsonProperty('codigoDocumentoSector')]
    private int $codigoDocumentoSector;

    /**
     * @var string $tipoDocumentoSector
     */
    #[JsonProperty('tipoDocumentoSector')]
    private string $tipoDocumentoSector;

    /**
     * @var ?string $nombre
     */
    #[JsonProperty('nombre')]
    private ?string $nombre;

    /**
     * @param array{
     *   codigoActividad: string,
     *   codigoDocumentoSector: int,
     *   tipoDocumentoSector: string,
     *   nombre?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->codigoActividad = $values['codigoActividad'];
        $this->codigoDocumentoSector = $values['codigoDocumentoSector'];
        $this->tipoDocumentoSector = $values['tipoDocumentoSector'];
        $this->nombre = $values['nombre'] ?? null;
    }

    /**
     * @return string
     */
    public function getCodigoActividad(): string
    {
        return $this->codigoActividad;
    }

    /**
     * @param string $value
     */
    public function setCodigoActividad(string $value): self
    {
        $this->codigoActividad = $value;
        $this->_setField('codigoActividad');
        return $this;
    }

    /**
     * @return int
     */
    public function getCodigoDocumentoSector(): int
    {
        return $this->codigoDocumentoSector;
    }

    /**
     * @param int $value
     */
    public function setCodigoDocumentoSector(int $value): self
    {
        $this->codigoDocumentoSector = $value;
        $this->_setField('codigoDocumentoSector');
        return $this;
    }

    /**
     * @return string
     */
    public function getTipoDocumentoSector(): string
    {
        return $this->tipoDocumentoSector;
    }

    /**
     * @param string $value
     */
    public function setTipoDocumentoSector(string $value): self
    {
        $this->tipoDocumentoSector = $value;
        $this->_setField('tipoDocumentoSector');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    /**
     * @param ?string $value
     */
    public function setNombre(?string $value = null): self
    {
        $this->nombre = $value;
        $this->_setField('nombre');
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
