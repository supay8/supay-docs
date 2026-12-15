<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;

class SectorField extends JsonSerializableType
{
    /**
     * @var string $json
     */
    #[JsonProperty('json')]
    private string $json;

    /**
     * @var bool $requerido
     */
    #[JsonProperty('requerido')]
    private bool $requerido;

    /**
     * @var string $tipo
     */
    #[JsonProperty('tipo')]
    private string $tipo;

    /**
     * @var ?string $etiqueta
     */
    #[JsonProperty('etiqueta')]
    private ?string $etiqueta;

    /**
     * @var ?string $ejemplo
     */
    #[JsonProperty('ejemplo')]
    private ?string $ejemplo;

    /**
     * @param array{
     *   json: string,
     *   requerido: bool,
     *   tipo: string,
     *   etiqueta?: ?string,
     *   ejemplo?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->json = $values['json'];
        $this->requerido = $values['requerido'];
        $this->tipo = $values['tipo'];
        $this->etiqueta = $values['etiqueta'] ?? null;
        $this->ejemplo = $values['ejemplo'] ?? null;
    }

    /**
     * @return string
     */
    public function getJson(): string
    {
        return $this->json;
    }

    /**
     * @param string $value
     */
    public function setJson(string $value): self
    {
        $this->json = $value;
        $this->_setField('json');
        return $this;
    }

    /**
     * @return bool
     */
    public function getRequerido(): bool
    {
        return $this->requerido;
    }

    /**
     * @param bool $value
     */
    public function setRequerido(bool $value): self
    {
        $this->requerido = $value;
        $this->_setField('requerido');
        return $this;
    }

    /**
     * @return string
     */
    public function getTipo(): string
    {
        return $this->tipo;
    }

    /**
     * @param string $value
     */
    public function setTipo(string $value): self
    {
        $this->tipo = $value;
        $this->_setField('tipo');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getEtiqueta(): ?string
    {
        return $this->etiqueta;
    }

    /**
     * @param ?string $value
     */
    public function setEtiqueta(?string $value = null): self
    {
        $this->etiqueta = $value;
        $this->_setField('etiqueta');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getEjemplo(): ?string
    {
        return $this->ejemplo;
    }

    /**
     * @param ?string $value
     */
    public function setEjemplo(?string $value = null): self
    {
        $this->ejemplo = $value;
        $this->_setField('ejemplo');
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
