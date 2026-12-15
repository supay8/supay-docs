<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

class SectorProfile extends JsonSerializableType
{
    /**
     * @var int $codigo
     */
    #[JsonProperty('codigo')]
    private int $codigo;

    /**
     * @var string $nombre
     */
    #[JsonProperty('nombre')]
    private string $nombre;

    /**
     * @var string $estado
     */
    #[JsonProperty('estado')]
    private string $estado;

    /**
     * @var int $tipoDocumento
     */
    #[JsonProperty('tipoDocumento')]
    private int $tipoDocumento;

    /**
     * @var string $operacion
     */
    #[JsonProperty('operacion')]
    private string $operacion;

    /**
     * @var string $fachada
     */
    #[JsonProperty('fachada')]
    private string $fachada;

    /**
     * @var ?string $layout
     */
    #[JsonProperty('layout')]
    private ?string $layout;

    /**
     * @var ?array<int> $modalidades
     */
    #[JsonProperty('modalidades'), ArrayType(['integer'])]
    private ?array $modalidades;

    /**
     * @var bool $soportado
     */
    #[JsonProperty('soportado')]
    private bool $soportado;

    /**
     * @var bool $tieneBuilder
     */
    #[JsonProperty('tieneBuilder')]
    private bool $tieneBuilder;

    /**
     * @var bool $emisionIndividual
     */
    #[JsonProperty('emisionIndividual')]
    private bool $emisionIndividual;

    /**
     * @var bool $emisionMasiva
     */
    #[JsonProperty('emisionMasiva')]
    private bool $emisionMasiva;

    /**
     * @var bool $requiereArchivo
     */
    #[JsonProperty('requiereArchivo')]
    private bool $requiereArchivo;

    /**
     * @var bool $conDetalle
     */
    #[JsonProperty('conDetalle')]
    private bool $conDetalle;

    /**
     * @var bool $detalleUnico
     */
    #[JsonProperty('detalleUnico')]
    private bool $detalleUnico;

    /**
     * @var bool $montoSujetoIvaCero
     */
    #[JsonProperty('montoSujetoIvaCero')]
    private bool $montoSujetoIvaCero;

    /**
     * @var bool $esAjuste
     */
    #[JsonProperty('esAjuste')]
    private bool $esAjuste;

    /**
     * @var ?bool $habilitado
     */
    #[JsonProperty('habilitado')]
    private ?bool $habilitado;

    /**
     * @var array<SectorField> $camposDatosSector
     */
    #[JsonProperty('camposDatosSector'), ArrayType([SectorField::class])]
    private array $camposDatosSector;

    /**
     * @var ?array<SectorField> $camposDatosSectorDetalle
     */
    #[JsonProperty('camposDatosSectorDetalle'), ArrayType([SectorField::class])]
    private ?array $camposDatosSectorDetalle;

    /**
     * @param array{
     *   codigo: int,
     *   nombre: string,
     *   estado: string,
     *   tipoDocumento: int,
     *   operacion: string,
     *   fachada: string,
     *   soportado: bool,
     *   tieneBuilder: bool,
     *   emisionIndividual: bool,
     *   emisionMasiva: bool,
     *   requiereArchivo: bool,
     *   conDetalle: bool,
     *   detalleUnico: bool,
     *   montoSujetoIvaCero: bool,
     *   esAjuste: bool,
     *   camposDatosSector: array<SectorField>,
     *   layout?: ?string,
     *   modalidades?: ?array<int>,
     *   habilitado?: ?bool,
     *   camposDatosSectorDetalle?: ?array<SectorField>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->codigo = $values['codigo'];
        $this->nombre = $values['nombre'];
        $this->estado = $values['estado'];
        $this->tipoDocumento = $values['tipoDocumento'];
        $this->operacion = $values['operacion'];
        $this->fachada = $values['fachada'];
        $this->layout = $values['layout'] ?? null;
        $this->modalidades = $values['modalidades'] ?? null;
        $this->soportado = $values['soportado'];
        $this->tieneBuilder = $values['tieneBuilder'];
        $this->emisionIndividual = $values['emisionIndividual'];
        $this->emisionMasiva = $values['emisionMasiva'];
        $this->requiereArchivo = $values['requiereArchivo'];
        $this->conDetalle = $values['conDetalle'];
        $this->detalleUnico = $values['detalleUnico'];
        $this->montoSujetoIvaCero = $values['montoSujetoIvaCero'];
        $this->esAjuste = $values['esAjuste'];
        $this->habilitado = $values['habilitado'] ?? null;
        $this->camposDatosSector = $values['camposDatosSector'];
        $this->camposDatosSectorDetalle = $values['camposDatosSectorDetalle'] ?? null;
    }

    /**
     * @return int
     */
    public function getCodigo(): int
    {
        return $this->codigo;
    }

    /**
     * @param int $value
     */
    public function setCodigo(int $value): self
    {
        $this->codigo = $value;
        $this->_setField('codigo');
        return $this;
    }

    /**
     * @return string
     */
    public function getNombre(): string
    {
        return $this->nombre;
    }

    /**
     * @param string $value
     */
    public function setNombre(string $value): self
    {
        $this->nombre = $value;
        $this->_setField('nombre');
        return $this;
    }

    /**
     * @return string
     */
    public function getEstado(): string
    {
        return $this->estado;
    }

    /**
     * @param string $value
     */
    public function setEstado(string $value): self
    {
        $this->estado = $value;
        $this->_setField('estado');
        return $this;
    }

    /**
     * @return int
     */
    public function getTipoDocumento(): int
    {
        return $this->tipoDocumento;
    }

    /**
     * @param int $value
     */
    public function setTipoDocumento(int $value): self
    {
        $this->tipoDocumento = $value;
        $this->_setField('tipoDocumento');
        return $this;
    }

    /**
     * @return string
     */
    public function getOperacion(): string
    {
        return $this->operacion;
    }

    /**
     * @param string $value
     */
    public function setOperacion(string $value): self
    {
        $this->operacion = $value;
        $this->_setField('operacion');
        return $this;
    }

    /**
     * @return string
     */
    public function getFachada(): string
    {
        return $this->fachada;
    }

    /**
     * @param string $value
     */
    public function setFachada(string $value): self
    {
        $this->fachada = $value;
        $this->_setField('fachada');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getLayout(): ?string
    {
        return $this->layout;
    }

    /**
     * @param ?string $value
     */
    public function setLayout(?string $value = null): self
    {
        $this->layout = $value;
        $this->_setField('layout');
        return $this;
    }

    /**
     * @return ?array<int>
     */
    public function getModalidades(): ?array
    {
        return $this->modalidades;
    }

    /**
     * @param ?array<int> $value
     */
    public function setModalidades(?array $value = null): self
    {
        $this->modalidades = $value;
        $this->_setField('modalidades');
        return $this;
    }

    /**
     * @return bool
     */
    public function getSoportado(): bool
    {
        return $this->soportado;
    }

    /**
     * @param bool $value
     */
    public function setSoportado(bool $value): self
    {
        $this->soportado = $value;
        $this->_setField('soportado');
        return $this;
    }

    /**
     * @return bool
     */
    public function getTieneBuilder(): bool
    {
        return $this->tieneBuilder;
    }

    /**
     * @param bool $value
     */
    public function setTieneBuilder(bool $value): self
    {
        $this->tieneBuilder = $value;
        $this->_setField('tieneBuilder');
        return $this;
    }

    /**
     * @return bool
     */
    public function getEmisionIndividual(): bool
    {
        return $this->emisionIndividual;
    }

    /**
     * @param bool $value
     */
    public function setEmisionIndividual(bool $value): self
    {
        $this->emisionIndividual = $value;
        $this->_setField('emisionIndividual');
        return $this;
    }

    /**
     * @return bool
     */
    public function getEmisionMasiva(): bool
    {
        return $this->emisionMasiva;
    }

    /**
     * @param bool $value
     */
    public function setEmisionMasiva(bool $value): self
    {
        $this->emisionMasiva = $value;
        $this->_setField('emisionMasiva');
        return $this;
    }

    /**
     * @return bool
     */
    public function getRequiereArchivo(): bool
    {
        return $this->requiereArchivo;
    }

    /**
     * @param bool $value
     */
    public function setRequiereArchivo(bool $value): self
    {
        $this->requiereArchivo = $value;
        $this->_setField('requiereArchivo');
        return $this;
    }

    /**
     * @return bool
     */
    public function getConDetalle(): bool
    {
        return $this->conDetalle;
    }

    /**
     * @param bool $value
     */
    public function setConDetalle(bool $value): self
    {
        $this->conDetalle = $value;
        $this->_setField('conDetalle');
        return $this;
    }

    /**
     * @return bool
     */
    public function getDetalleUnico(): bool
    {
        return $this->detalleUnico;
    }

    /**
     * @param bool $value
     */
    public function setDetalleUnico(bool $value): self
    {
        $this->detalleUnico = $value;
        $this->_setField('detalleUnico');
        return $this;
    }

    /**
     * @return bool
     */
    public function getMontoSujetoIvaCero(): bool
    {
        return $this->montoSujetoIvaCero;
    }

    /**
     * @param bool $value
     */
    public function setMontoSujetoIvaCero(bool $value): self
    {
        $this->montoSujetoIvaCero = $value;
        $this->_setField('montoSujetoIvaCero');
        return $this;
    }

    /**
     * @return bool
     */
    public function getEsAjuste(): bool
    {
        return $this->esAjuste;
    }

    /**
     * @param bool $value
     */
    public function setEsAjuste(bool $value): self
    {
        $this->esAjuste = $value;
        $this->_setField('esAjuste');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getHabilitado(): ?bool
    {
        return $this->habilitado;
    }

    /**
     * @param ?bool $value
     */
    public function setHabilitado(?bool $value = null): self
    {
        $this->habilitado = $value;
        $this->_setField('habilitado');
        return $this;
    }

    /**
     * @return array<SectorField>
     */
    public function getCamposDatosSector(): array
    {
        return $this->camposDatosSector;
    }

    /**
     * @param array<SectorField> $value
     */
    public function setCamposDatosSector(array $value): self
    {
        $this->camposDatosSector = $value;
        $this->_setField('camposDatosSector');
        return $this;
    }

    /**
     * @return ?array<SectorField>
     */
    public function getCamposDatosSectorDetalle(): ?array
    {
        return $this->camposDatosSectorDetalle;
    }

    /**
     * @param ?array<SectorField> $value
     */
    public function setCamposDatosSectorDetalle(?array $value = null): self
    {
        $this->camposDatosSectorDetalle = $value;
        $this->_setField('camposDatosSectorDetalle');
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
