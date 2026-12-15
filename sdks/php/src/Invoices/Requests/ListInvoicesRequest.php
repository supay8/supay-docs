<?php

namespace Supay\Invoices\Requests;

use Supay\Core\Json\JsonSerializableType;
use DateTime;

class ListInvoicesRequest extends JsonSerializableType
{
    /**
     * @var ?string $posId Solo facturas de este punto de venta.
     */
    private ?string $posId;

    /**
     * @var ?string $status Uno o varios estados separados por coma, por ejemplo `PENDING,OFFLINE`.
     */
    private ?string $status;

    /**
     * @var ?string $q Busca por número
     */
    private ?string $q;

    /**
     * @var ?DateTime $from Desde esta fecha (RFC3339).
     */
    private ?DateTime $from;

    /**
     * @var ?DateTime $to Hasta esta fecha (RFC3339).
     */
    private ?DateTime $to;

    /**
     * @var ?int $limit Facturas por página (máximo 200).
     */
    private ?int $limit;

    /**
     * @var ?int $offset Cuántas facturas saltar.
     */
    private ?int $offset;

    /**
     * @param array{
     *   posId?: ?string,
     *   status?: ?string,
     *   q?: ?string,
     *   from?: ?DateTime,
     *   to?: ?DateTime,
     *   limit?: ?int,
     *   offset?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->posId = $values['posId'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->q = $values['q'] ?? null;
        $this->from = $values['from'] ?? null;
        $this->to = $values['to'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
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
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @param ?string $value
     */
    public function setStatus(?string $value = null): self
    {
        $this->status = $value;
        $this->_setField('status');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getQ(): ?string
    {
        return $this->q;
    }

    /**
     * @param ?string $value
     */
    public function setQ(?string $value = null): self
    {
        $this->q = $value;
        $this->_setField('q');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getFrom(): ?DateTime
    {
        return $this->from;
    }

    /**
     * @param ?DateTime $value
     */
    public function setFrom(?DateTime $value = null): self
    {
        $this->from = $value;
        $this->_setField('from');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getTo(): ?DateTime
    {
        return $this->to;
    }

    /**
     * @param ?DateTime $value
     */
    public function setTo(?DateTime $value = null): self
    {
        $this->to = $value;
        $this->_setField('to');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getLimit(): ?int
    {
        return $this->limit;
    }

    /**
     * @param ?int $value
     */
    public function setLimit(?int $value = null): self
    {
        $this->limit = $value;
        $this->_setField('limit');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getOffset(): ?int
    {
        return $this->offset;
    }

    /**
     * @param ?int $value
     */
    public function setOffset(?int $value = null): self
    {
        $this->offset = $value;
        $this->_setField('offset');
        return $this;
    }
}
