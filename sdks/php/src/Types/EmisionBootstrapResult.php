<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class EmisionBootstrapResult extends JsonSerializableType
{
    /**
     * @var array<SiatActividad> $actividades
     */
    #[JsonProperty('actividades'), ArrayType([SiatActividad::class])]
    private array $actividades;

    /**
     * @var array<DocumentoSectorItem> $documentosSector
     */
    #[JsonProperty('documentosSector'), ArrayType([DocumentoSectorItem::class])]
    private array $documentosSector;

    /**
     * @var array<SiatLeyenda> $leyendas
     */
    #[JsonProperty('leyendas'), ArrayType([SiatLeyenda::class])]
    private array $leyendas;

    /**
     * @var array<CatalogCodigoDesc> $tiposMoneda
     */
    #[JsonProperty('tiposMoneda'), ArrayType([CatalogCodigoDesc::class])]
    private array $tiposMoneda;

    /**
     * @var array<CatalogCodigoDesc> $metodosPago
     */
    #[JsonProperty('metodosPago'), ArrayType([CatalogCodigoDesc::class])]
    private array $metodosPago;

    /**
     * @var array<CatalogCodigoDesc> $unidadesMedida
     */
    #[JsonProperty('unidadesMedida'), ArrayType([CatalogCodigoDesc::class])]
    private array $unidadesMedida;

    /**
     * @var array<CatalogCodigoDesc> $tiposDocumentoIdentidad
     */
    #[JsonProperty('tiposDocumentoIdentidad'), ArrayType([CatalogCodigoDesc::class])]
    private array $tiposDocumentoIdentidad;

    /**
     * @var array<CatalogCodigoDesc> $motivosAnulacion
     */
    #[JsonProperty('motivosAnulacion'), ArrayType([CatalogCodigoDesc::class])]
    private array $motivosAnulacion;

    /**
     * @param array{
     *   actividades: array<SiatActividad>,
     *   documentosSector: array<DocumentoSectorItem>,
     *   leyendas: array<SiatLeyenda>,
     *   tiposMoneda: array<CatalogCodigoDesc>,
     *   metodosPago: array<CatalogCodigoDesc>,
     *   unidadesMedida: array<CatalogCodigoDesc>,
     *   tiposDocumentoIdentidad: array<CatalogCodigoDesc>,
     *   motivosAnulacion: array<CatalogCodigoDesc>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->actividades = $values['actividades'];
        $this->documentosSector = $values['documentosSector'];
        $this->leyendas = $values['leyendas'];
        $this->tiposMoneda = $values['tiposMoneda'];
        $this->metodosPago = $values['metodosPago'];
        $this->unidadesMedida = $values['unidadesMedida'];
        $this->tiposDocumentoIdentidad = $values['tiposDocumentoIdentidad'];
        $this->motivosAnulacion = $values['motivosAnulacion'];
    }

    /**
     * @return array<SiatActividad>
     */
    public function getActividades(): array
    {
        return $this->actividades;
    }

    /**
     * @param array<SiatActividad> $value
     */
    public function setActividades(array $value): self
    {
        $this->actividades = $value;
        $this->_setField('actividades');
        return $this;
    }

    /**
     * @return array<DocumentoSectorItem>
     */
    public function getDocumentosSector(): array
    {
        return $this->documentosSector;
    }

    /**
     * @param array<DocumentoSectorItem> $value
     */
    public function setDocumentosSector(array $value): self
    {
        $this->documentosSector = $value;
        $this->_setField('documentosSector');
        return $this;
    }

    /**
     * @return array<SiatLeyenda>
     */
    public function getLeyendas(): array
    {
        return $this->leyendas;
    }

    /**
     * @param array<SiatLeyenda> $value
     */
    public function setLeyendas(array $value): self
    {
        $this->leyendas = $value;
        $this->_setField('leyendas');
        return $this;
    }

    /**
     * @return array<CatalogCodigoDesc>
     */
    public function getTiposMoneda(): array
    {
        return $this->tiposMoneda;
    }

    /**
     * @param array<CatalogCodigoDesc> $value
     */
    public function setTiposMoneda(array $value): self
    {
        $this->tiposMoneda = $value;
        $this->_setField('tiposMoneda');
        return $this;
    }

    /**
     * @return array<CatalogCodigoDesc>
     */
    public function getMetodosPago(): array
    {
        return $this->metodosPago;
    }

    /**
     * @param array<CatalogCodigoDesc> $value
     */
    public function setMetodosPago(array $value): self
    {
        $this->metodosPago = $value;
        $this->_setField('metodosPago');
        return $this;
    }

    /**
     * @return array<CatalogCodigoDesc>
     */
    public function getUnidadesMedida(): array
    {
        return $this->unidadesMedida;
    }

    /**
     * @param array<CatalogCodigoDesc> $value
     */
    public function setUnidadesMedida(array $value): self
    {
        $this->unidadesMedida = $value;
        $this->_setField('unidadesMedida');
        return $this;
    }

    /**
     * @return array<CatalogCodigoDesc>
     */
    public function getTiposDocumentoIdentidad(): array
    {
        return $this->tiposDocumentoIdentidad;
    }

    /**
     * @param array<CatalogCodigoDesc> $value
     */
    public function setTiposDocumentoIdentidad(array $value): self
    {
        $this->tiposDocumentoIdentidad = $value;
        $this->_setField('tiposDocumentoIdentidad');
        return $this;
    }

    /**
     * @return array<CatalogCodigoDesc>
     */
    public function getMotivosAnulacion(): array
    {
        return $this->motivosAnulacion;
    }

    /**
     * @param array<CatalogCodigoDesc> $value
     */
    public function setMotivosAnulacion(array $value): self
    {
        $this->motivosAnulacion = $value;
        $this->_setField('motivosAnulacion');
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
