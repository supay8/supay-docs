<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

/**
 * Lista de requisitos faltantes para emitir. Además de las operaciones de
 * catálogo, `missing` puede incluir "certificate" (sin certificado P12
 * activo) o "certificate_expired" (certificado vencido).
 */
class CatalogReadiness extends JsonSerializableType
{
    /**
     * @var bool $ready `true` si el punto de venta puede emitir.
     */
    #[JsonProperty('ready')]
    private bool $ready;

    /**
     * @var ?array<string> $missing Lo que falta para emitir (catálogos, `certificate`, `certificate_expired`...).
     */
    #[JsonProperty('missing'), ArrayType(['string'])]
    private ?array $missing;

    /**
     * @var array<CatalogSyncState> $states
     */
    #[JsonProperty('states'), ArrayType([CatalogSyncState::class])]
    private array $states;

    /**
     * @param array{
     *   ready: bool,
     *   states: array<CatalogSyncState>,
     *   missing?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->ready = $values['ready'];
        $this->missing = $values['missing'] ?? null;
        $this->states = $values['states'];
    }

    /**
     * @return bool
     */
    public function getReady(): bool
    {
        return $this->ready;
    }

    /**
     * @param bool $value
     */
    public function setReady(bool $value): self
    {
        $this->ready = $value;
        $this->_setField('ready');
        return $this;
    }

    /**
     * @return ?array<string>
     */
    public function getMissing(): ?array
    {
        return $this->missing;
    }

    /**
     * @param ?array<string> $value
     */
    public function setMissing(?array $value = null): self
    {
        $this->missing = $value;
        $this->_setField('missing');
        return $this;
    }

    /**
     * @return array<CatalogSyncState>
     */
    public function getStates(): array
    {
        return $this->states;
    }

    /**
     * @param array<CatalogSyncState> $value
     */
    public function setStates(array $value): self
    {
        $this->states = $value;
        $this->_setField('states');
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
