<?php

namespace Supay\Siat\Requests;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use DateTime;
use Supay\Core\Types\Date;

class SignificantEventRequest extends JsonSerializableType
{
    /**
     * @var int $codigoMotivoEvento
     */
    #[JsonProperty('codigoMotivoEvento')]
    private int $codigoMotivoEvento;

    /**
     * @var string $descripcion
     */
    #[JsonProperty('descripcion')]
    private string $descripcion;

    /**
     * @var string $cufdEvento
     */
    #[JsonProperty('cufdEvento')]
    private string $cufdEvento;

    /**
     * @var DateTime $fechaHoraInicioEvento
     */
    #[JsonProperty('fechaHoraInicioEvento'), Date(Date::TYPE_DATETIME)]
    private DateTime $fechaHoraInicioEvento;

    /**
     * @var DateTime $fechaHoraFinEvento
     */
    #[JsonProperty('fechaHoraFinEvento'), Date(Date::TYPE_DATETIME)]
    private DateTime $fechaHoraFinEvento;

    /**
     * @param array{
     *   codigoMotivoEvento: int,
     *   descripcion: string,
     *   cufdEvento: string,
     *   fechaHoraInicioEvento: DateTime,
     *   fechaHoraFinEvento: DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->codigoMotivoEvento = $values['codigoMotivoEvento'];
        $this->descripcion = $values['descripcion'];
        $this->cufdEvento = $values['cufdEvento'];
        $this->fechaHoraInicioEvento = $values['fechaHoraInicioEvento'];
        $this->fechaHoraFinEvento = $values['fechaHoraFinEvento'];
    }

    /**
     * @return int
     */
    public function getCodigoMotivoEvento(): int
    {
        return $this->codigoMotivoEvento;
    }

    /**
     * @param int $value
     */
    public function setCodigoMotivoEvento(int $value): self
    {
        $this->codigoMotivoEvento = $value;
        $this->_setField('codigoMotivoEvento');
        return $this;
    }

    /**
     * @return string
     */
    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    /**
     * @param string $value
     */
    public function setDescripcion(string $value): self
    {
        $this->descripcion = $value;
        $this->_setField('descripcion');
        return $this;
    }

    /**
     * @return string
     */
    public function getCufdEvento(): string
    {
        return $this->cufdEvento;
    }

    /**
     * @param string $value
     */
    public function setCufdEvento(string $value): self
    {
        $this->cufdEvento = $value;
        $this->_setField('cufdEvento');
        return $this;
    }

    /**
     * @return DateTime
     */
    public function getFechaHoraInicioEvento(): DateTime
    {
        return $this->fechaHoraInicioEvento;
    }

    /**
     * @param DateTime $value
     */
    public function setFechaHoraInicioEvento(DateTime $value): self
    {
        $this->fechaHoraInicioEvento = $value;
        $this->_setField('fechaHoraInicioEvento');
        return $this;
    }

    /**
     * @return DateTime
     */
    public function getFechaHoraFinEvento(): DateTime
    {
        return $this->fechaHoraFinEvento;
    }

    /**
     * @param DateTime $value
     */
    public function setFechaHoraFinEvento(DateTime $value): self
    {
        $this->fechaHoraFinEvento = $value;
        $this->_setField('fechaHoraFinEvento');
        return $this;
    }
}
