<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;
use DateTime;
use Supay\Core\Types\Date;

class Invoice extends JsonSerializableType
{
    /**
     * @var string $id ID de la factura en Supay. Guárdalo para consultar, descargar y anular.
     */
    #[JsonProperty('id')]
    private string $id;

    /**
     * @var string $companyId
     */
    #[JsonProperty('companyId')]
    private string $companyId;

    /**
     * @var string $customerId
     */
    #[JsonProperty('customerId')]
    private string $customerId;

    /**
     * @var string $posId
     */
    #[JsonProperty('posId')]
    private string $posId;

    /**
     * @var ?string $cufdId
     */
    #[JsonProperty('cufdId')]
    private ?string $cufdId;

    /**
     * @var ?string $contingencyEventId Evento de contingencia, cuando `status` es `OFFLINE`.
     */
    #[JsonProperty('contingencyEventId')]
    private ?string $contingencyEventId;

    /**
     * @var ?string $ajustaFacturaId
     */
    #[JsonProperty('ajustaFacturaId')]
    private ?string $ajustaFacturaId;

    /**
     * @var int $invoiceNumber Número correlativo de la factura.
     */
    #[JsonProperty('invoiceNumber')]
    private int $invoiceNumber;

    /**
     * @var value-of<InvoiceStatus> $status
     */
    #[JsonProperty('status')]
    private string $status;

    /**
     * @var ?string $cuf Código Único de Facturación asignado al emitir.
     */
    #[JsonProperty('cuf')]
    private ?string $cuf;

    /**
     * @var float $subtotal
     */
    #[JsonProperty('subtotal')]
    private float $subtotal;

    /**
     * @var float $discount
     */
    #[JsonProperty('discount')]
    private float $discount;

    /**
     * @var float $total
     */
    #[JsonProperty('total')]
    private float $total;

    /**
     * @var int $codigoMetodoPago
     */
    #[JsonProperty('codigoMetodoPago')]
    private int $codigoMetodoPago;

    /**
     * @var int $codigoMoneda
     */
    #[JsonProperty('codigoMoneda')]
    private int $codigoMoneda;

    /**
     * @var float $tipoCambio
     */
    #[JsonProperty('tipoCambio')]
    private float $tipoCambio;

    /**
     * @var int $codigoDocumentoSector
     */
    #[JsonProperty('codigoDocumentoSector')]
    private int $codigoDocumentoSector;

    /**
     * @var int $codigoTipoFactura
     */
    #[JsonProperty('codigoTipoFactura')]
    private int $codigoTipoFactura;

    /**
     * @var ?string $layout
     */
    #[JsonProperty('layout')]
    private ?string $layout;

    /**
     * @var int $modalidad
     */
    #[JsonProperty('modalidad')]
    private int $modalidad;

    /**
     * @var ?string $nombreEstudiante
     */
    #[JsonProperty('nombreEstudiante')]
    private ?string $nombreEstudiante;

    /**
     * @var ?string $periodoFacturado
     */
    #[JsonProperty('periodoFacturado')]
    private ?string $periodoFacturado;

    /**
     * @var ?array<string, mixed> $sectorData
     */
    #[JsonProperty('sectorData'), ArrayType(['string' => 'mixed'])]
    private ?array $sectorData;

    /**
     * @var value-of<EmissionType> $emissionType
     */
    #[JsonProperty('emissionType')]
    private string $emissionType;

    /**
     * @var DateTime $issueDate
     */
    #[JsonProperty('issueDate'), Date(Date::TYPE_DATETIME)]
    private DateTime $issueDate;

    /**
     * @var ?int $motivoAnulacion
     */
    #[JsonProperty('motivoAnulacion')]
    private ?int $motivoAnulacion;

    /**
     * @var ?DateTime $fechaAnulacion
     */
    #[JsonProperty('fechaAnulacion'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $fechaAnulacion;

    /**
     * @var ?string $siatReceptionCode
     */
    #[JsonProperty('siatReceptionCode')]
    private ?string $siatReceptionCode;

    /**
     * @var ?array<SiatMensaje> $siatMensajes Mensajes del SIAT (observaciones o motivos de rechazo).
     */
    #[JsonProperty('siatMensajes'), ArrayType([SiatMensaje::class])]
    private ?array $siatMensajes;

    /**
     * @var InvoiceCustomer $customer
     */
    #[JsonProperty('customer')]
    private InvoiceCustomer $customer;

    /**
     * @var array<InvoiceItem> $items
     */
    #[JsonProperty('items'), ArrayType([InvoiceItem::class])]
    private array $items;

    /**
     * @var DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    private DateTime $createdAt;

    /**
     * @var ?Company $company
     */
    #[JsonProperty('company')]
    private ?Company $company;

    /**
     * @var ?PointOfSale $pos
     */
    #[JsonProperty('pos')]
    private ?PointOfSale $pos;

    /**
     * @var ?CufdRecord $cufdRecord
     */
    #[JsonProperty('cufdRecord')]
    private ?CufdRecord $cufdRecord;

    /**
     * @var ?string $xml
     */
    #[JsonProperty('xml')]
    private ?string $xml;

    /**
     * @var ?string $xmlHash
     */
    #[JsonProperty('xmlHash')]
    private ?string $xmlHash;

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
     * @param array{
     *   id: string,
     *   companyId: string,
     *   customerId: string,
     *   posId: string,
     *   invoiceNumber: int,
     *   status: value-of<InvoiceStatus>,
     *   subtotal: float,
     *   discount: float,
     *   total: float,
     *   codigoMetodoPago: int,
     *   codigoMoneda: int,
     *   tipoCambio: float,
     *   codigoDocumentoSector: int,
     *   codigoTipoFactura: int,
     *   modalidad: int,
     *   emissionType: value-of<EmissionType>,
     *   issueDate: DateTime,
     *   customer: InvoiceCustomer,
     *   items: array<InvoiceItem>,
     *   createdAt: DateTime,
     *   cufdId?: ?string,
     *   contingencyEventId?: ?string,
     *   ajustaFacturaId?: ?string,
     *   cuf?: ?string,
     *   layout?: ?string,
     *   nombreEstudiante?: ?string,
     *   periodoFacturado?: ?string,
     *   sectorData?: ?array<string, mixed>,
     *   motivoAnulacion?: ?int,
     *   fechaAnulacion?: ?DateTime,
     *   siatReceptionCode?: ?string,
     *   siatMensajes?: ?array<SiatMensaje>,
     *   company?: ?Company,
     *   pos?: ?PointOfSale,
     *   cufdRecord?: ?CufdRecord,
     *   xml?: ?string,
     *   xmlHash?: ?string,
     *   archivo?: ?string,
     *   hashArchivo?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->companyId = $values['companyId'];
        $this->customerId = $values['customerId'];
        $this->posId = $values['posId'];
        $this->cufdId = $values['cufdId'] ?? null;
        $this->contingencyEventId = $values['contingencyEventId'] ?? null;
        $this->ajustaFacturaId = $values['ajustaFacturaId'] ?? null;
        $this->invoiceNumber = $values['invoiceNumber'];
        $this->status = $values['status'];
        $this->cuf = $values['cuf'] ?? null;
        $this->subtotal = $values['subtotal'];
        $this->discount = $values['discount'];
        $this->total = $values['total'];
        $this->codigoMetodoPago = $values['codigoMetodoPago'];
        $this->codigoMoneda = $values['codigoMoneda'];
        $this->tipoCambio = $values['tipoCambio'];
        $this->codigoDocumentoSector = $values['codigoDocumentoSector'];
        $this->codigoTipoFactura = $values['codigoTipoFactura'];
        $this->layout = $values['layout'] ?? null;
        $this->modalidad = $values['modalidad'];
        $this->nombreEstudiante = $values['nombreEstudiante'] ?? null;
        $this->periodoFacturado = $values['periodoFacturado'] ?? null;
        $this->sectorData = $values['sectorData'] ?? null;
        $this->emissionType = $values['emissionType'];
        $this->issueDate = $values['issueDate'];
        $this->motivoAnulacion = $values['motivoAnulacion'] ?? null;
        $this->fechaAnulacion = $values['fechaAnulacion'] ?? null;
        $this->siatReceptionCode = $values['siatReceptionCode'] ?? null;
        $this->siatMensajes = $values['siatMensajes'] ?? null;
        $this->customer = $values['customer'];
        $this->items = $values['items'];
        $this->createdAt = $values['createdAt'];
        $this->company = $values['company'] ?? null;
        $this->pos = $values['pos'] ?? null;
        $this->cufdRecord = $values['cufdRecord'] ?? null;
        $this->xml = $values['xml'] ?? null;
        $this->xmlHash = $values['xmlHash'] ?? null;
        $this->archivo = $values['archivo'] ?? null;
        $this->hashArchivo = $values['hashArchivo'] ?? null;
    }

    /**
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * @param string $value
     */
    public function setId(string $value): self
    {
        $this->id = $value;
        $this->_setField('id');
        return $this;
    }

    /**
     * @return string
     */
    public function getCompanyId(): string
    {
        return $this->companyId;
    }

    /**
     * @param string $value
     */
    public function setCompanyId(string $value): self
    {
        $this->companyId = $value;
        $this->_setField('companyId');
        return $this;
    }

    /**
     * @return string
     */
    public function getCustomerId(): string
    {
        return $this->customerId;
    }

    /**
     * @param string $value
     */
    public function setCustomerId(string $value): self
    {
        $this->customerId = $value;
        $this->_setField('customerId');
        return $this;
    }

    /**
     * @return string
     */
    public function getPosId(): string
    {
        return $this->posId;
    }

    /**
     * @param string $value
     */
    public function setPosId(string $value): self
    {
        $this->posId = $value;
        $this->_setField('posId');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getCufdId(): ?string
    {
        return $this->cufdId;
    }

    /**
     * @param ?string $value
     */
    public function setCufdId(?string $value = null): self
    {
        $this->cufdId = $value;
        $this->_setField('cufdId');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getContingencyEventId(): ?string
    {
        return $this->contingencyEventId;
    }

    /**
     * @param ?string $value
     */
    public function setContingencyEventId(?string $value = null): self
    {
        $this->contingencyEventId = $value;
        $this->_setField('contingencyEventId');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getAjustaFacturaId(): ?string
    {
        return $this->ajustaFacturaId;
    }

    /**
     * @param ?string $value
     */
    public function setAjustaFacturaId(?string $value = null): self
    {
        $this->ajustaFacturaId = $value;
        $this->_setField('ajustaFacturaId');
        return $this;
    }

    /**
     * @return int
     */
    public function getInvoiceNumber(): int
    {
        return $this->invoiceNumber;
    }

    /**
     * @param int $value
     */
    public function setInvoiceNumber(int $value): self
    {
        $this->invoiceNumber = $value;
        $this->_setField('invoiceNumber');
        return $this;
    }

    /**
     * @return value-of<InvoiceStatus>
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @param value-of<InvoiceStatus> $value
     */
    public function setStatus(string $value): self
    {
        $this->status = $value;
        $this->_setField('status');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getCuf(): ?string
    {
        return $this->cuf;
    }

    /**
     * @param ?string $value
     */
    public function setCuf(?string $value = null): self
    {
        $this->cuf = $value;
        $this->_setField('cuf');
        return $this;
    }

    /**
     * @return float
     */
    public function getSubtotal(): float
    {
        return $this->subtotal;
    }

    /**
     * @param float $value
     */
    public function setSubtotal(float $value): self
    {
        $this->subtotal = $value;
        $this->_setField('subtotal');
        return $this;
    }

    /**
     * @return float
     */
    public function getDiscount(): float
    {
        return $this->discount;
    }

    /**
     * @param float $value
     */
    public function setDiscount(float $value): self
    {
        $this->discount = $value;
        $this->_setField('discount');
        return $this;
    }

    /**
     * @return float
     */
    public function getTotal(): float
    {
        return $this->total;
    }

    /**
     * @param float $value
     */
    public function setTotal(float $value): self
    {
        $this->total = $value;
        $this->_setField('total');
        return $this;
    }

    /**
     * @return int
     */
    public function getCodigoMetodoPago(): int
    {
        return $this->codigoMetodoPago;
    }

    /**
     * @param int $value
     */
    public function setCodigoMetodoPago(int $value): self
    {
        $this->codigoMetodoPago = $value;
        $this->_setField('codigoMetodoPago');
        return $this;
    }

    /**
     * @return int
     */
    public function getCodigoMoneda(): int
    {
        return $this->codigoMoneda;
    }

    /**
     * @param int $value
     */
    public function setCodigoMoneda(int $value): self
    {
        $this->codigoMoneda = $value;
        $this->_setField('codigoMoneda');
        return $this;
    }

    /**
     * @return float
     */
    public function getTipoCambio(): float
    {
        return $this->tipoCambio;
    }

    /**
     * @param float $value
     */
    public function setTipoCambio(float $value): self
    {
        $this->tipoCambio = $value;
        $this->_setField('tipoCambio');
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
     * @return int
     */
    public function getCodigoTipoFactura(): int
    {
        return $this->codigoTipoFactura;
    }

    /**
     * @param int $value
     */
    public function setCodigoTipoFactura(int $value): self
    {
        $this->codigoTipoFactura = $value;
        $this->_setField('codigoTipoFactura');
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
     * @return int
     */
    public function getModalidad(): int
    {
        return $this->modalidad;
    }

    /**
     * @param int $value
     */
    public function setModalidad(int $value): self
    {
        $this->modalidad = $value;
        $this->_setField('modalidad');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getNombreEstudiante(): ?string
    {
        return $this->nombreEstudiante;
    }

    /**
     * @param ?string $value
     */
    public function setNombreEstudiante(?string $value = null): self
    {
        $this->nombreEstudiante = $value;
        $this->_setField('nombreEstudiante');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getPeriodoFacturado(): ?string
    {
        return $this->periodoFacturado;
    }

    /**
     * @param ?string $value
     */
    public function setPeriodoFacturado(?string $value = null): self
    {
        $this->periodoFacturado = $value;
        $this->_setField('periodoFacturado');
        return $this;
    }

    /**
     * @return ?array<string, mixed>
     */
    public function getSectorData(): ?array
    {
        return $this->sectorData;
    }

    /**
     * @param ?array<string, mixed> $value
     */
    public function setSectorData(?array $value = null): self
    {
        $this->sectorData = $value;
        $this->_setField('sectorData');
        return $this;
    }

    /**
     * @return value-of<EmissionType>
     */
    public function getEmissionType(): string
    {
        return $this->emissionType;
    }

    /**
     * @param value-of<EmissionType> $value
     */
    public function setEmissionType(string $value): self
    {
        $this->emissionType = $value;
        $this->_setField('emissionType');
        return $this;
    }

    /**
     * @return DateTime
     */
    public function getIssueDate(): DateTime
    {
        return $this->issueDate;
    }

    /**
     * @param DateTime $value
     */
    public function setIssueDate(DateTime $value): self
    {
        $this->issueDate = $value;
        $this->_setField('issueDate');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getMotivoAnulacion(): ?int
    {
        return $this->motivoAnulacion;
    }

    /**
     * @param ?int $value
     */
    public function setMotivoAnulacion(?int $value = null): self
    {
        $this->motivoAnulacion = $value;
        $this->_setField('motivoAnulacion');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getFechaAnulacion(): ?DateTime
    {
        return $this->fechaAnulacion;
    }

    /**
     * @param ?DateTime $value
     */
    public function setFechaAnulacion(?DateTime $value = null): self
    {
        $this->fechaAnulacion = $value;
        $this->_setField('fechaAnulacion');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getSiatReceptionCode(): ?string
    {
        return $this->siatReceptionCode;
    }

    /**
     * @param ?string $value
     */
    public function setSiatReceptionCode(?string $value = null): self
    {
        $this->siatReceptionCode = $value;
        $this->_setField('siatReceptionCode');
        return $this;
    }

    /**
     * @return ?array<SiatMensaje>
     */
    public function getSiatMensajes(): ?array
    {
        return $this->siatMensajes;
    }

    /**
     * @param ?array<SiatMensaje> $value
     */
    public function setSiatMensajes(?array $value = null): self
    {
        $this->siatMensajes = $value;
        $this->_setField('siatMensajes');
        return $this;
    }

    /**
     * @return InvoiceCustomer
     */
    public function getCustomer(): InvoiceCustomer
    {
        return $this->customer;
    }

    /**
     * @param InvoiceCustomer $value
     */
    public function setCustomer(InvoiceCustomer $value): self
    {
        $this->customer = $value;
        $this->_setField('customer');
        return $this;
    }

    /**
     * @return array<InvoiceItem>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * @param array<InvoiceItem> $value
     */
    public function setItems(array $value): self
    {
        $this->items = $value;
        $this->_setField('items');
        return $this;
    }

    /**
     * @return DateTime
     */
    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    /**
     * @param DateTime $value
     */
    public function setCreatedAt(DateTime $value): self
    {
        $this->createdAt = $value;
        $this->_setField('createdAt');
        return $this;
    }

    /**
     * @return ?Company
     */
    public function getCompany(): ?Company
    {
        return $this->company;
    }

    /**
     * @param ?Company $value
     */
    public function setCompany(?Company $value = null): self
    {
        $this->company = $value;
        $this->_setField('company');
        return $this;
    }

    /**
     * @return ?PointOfSale
     */
    public function getPos(): ?PointOfSale
    {
        return $this->pos;
    }

    /**
     * @param ?PointOfSale $value
     */
    public function setPos(?PointOfSale $value = null): self
    {
        $this->pos = $value;
        $this->_setField('pos');
        return $this;
    }

    /**
     * @return ?CufdRecord
     */
    public function getCufdRecord(): ?CufdRecord
    {
        return $this->cufdRecord;
    }

    /**
     * @param ?CufdRecord $value
     */
    public function setCufdRecord(?CufdRecord $value = null): self
    {
        $this->cufdRecord = $value;
        $this->_setField('cufdRecord');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getXml(): ?string
    {
        return $this->xml;
    }

    /**
     * @param ?string $value
     */
    public function setXml(?string $value = null): self
    {
        $this->xml = $value;
        $this->_setField('xml');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getXmlHash(): ?string
    {
        return $this->xmlHash;
    }

    /**
     * @param ?string $value
     */
    public function setXmlHash(?string $value = null): self
    {
        $this->xmlHash = $value;
        $this->_setField('xmlHash');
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
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
