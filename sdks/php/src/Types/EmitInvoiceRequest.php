<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

/**
 * Datos de la venta. Supay completa emisor, número, CUF y totales.
 */
class EmitInvoiceRequest extends JsonSerializableType
{
    /**
     * @var string $posId ID del punto de venta que emite. Debe tener el setup completo.
     */
    #[JsonProperty('posId')]
    private string $posId;

    /**
     * @var CustomerInput $customer
     */
    #[JsonProperty('customer')]
    private CustomerInput $customer;

    /**
     * @var ?array<InvoiceItemInput> $items Productos o servicios vendidos. Obligatorio salvo en notas de ajuste, que copian las líneas de la factura original.
     */
    #[JsonProperty('items'), ArrayType([InvoiceItemInput::class])]
    private ?array $items;

    /**
     * @var ?value-of<InvoiceType> $invoiceType
     */
    #[JsonProperty('invoiceType')]
    private ?string $invoiceType;

    /**
     * Código del sector como texto: "1" Compra-Venta, "11" Educación, "24" Nota de
     * crédito-débito, etc. Recomendado: envíalo siempre. "auto" lo infiere.
     *
     * @var ?string $sector
     */
    #[JsonProperty('sector')]
    private ?string $sector;

    /**
     * @var ?array<string, mixed> $data Campos extra del sector (ver `invoices.listSectors`). Vacío u omitido en Compra-Venta.
     */
    #[JsonProperty('data'), ArrayType(['string' => 'mixed'])]
    private ?array $data;

    /**
     * @var ?string $layout Solo sector 24: `nota_credito_debito` o `nota_fiscal_credito_debito`.
     */
    #[JsonProperty('layout')]
    private ?string $layout;

    /**
     * @var ?string $referenceInvoiceId Solo notas de ajuste (24, 29, 47, 48). ID de la factura original, de la misma empresa y cliente.
     */
    #[JsonProperty('referenceInvoiceId')]
    private ?string $referenceInvoiceId;

    /**
     * @var ?PaymentInput $payment
     */
    #[JsonProperty('payment')]
    private ?PaymentInput $payment;

    /**
     * @var ?float $total Solo sectores sin detalle de ítems.
     */
    #[JsonProperty('total')]
    private ?float $total;

    /**
     * @param array{
     *   posId: string,
     *   customer: CustomerInput,
     *   items?: ?array<InvoiceItemInput>,
     *   invoiceType?: ?value-of<InvoiceType>,
     *   sector?: ?string,
     *   data?: ?array<string, mixed>,
     *   layout?: ?string,
     *   referenceInvoiceId?: ?string,
     *   payment?: ?PaymentInput,
     *   total?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->posId = $values['posId'];
        $this->customer = $values['customer'];
        $this->items = $values['items'] ?? null;
        $this->invoiceType = $values['invoiceType'] ?? null;
        $this->sector = $values['sector'] ?? null;
        $this->data = $values['data'] ?? null;
        $this->layout = $values['layout'] ?? null;
        $this->referenceInvoiceId = $values['referenceInvoiceId'] ?? null;
        $this->payment = $values['payment'] ?? null;
        $this->total = $values['total'] ?? null;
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
     * @return CustomerInput
     */
    public function getCustomer(): CustomerInput
    {
        return $this->customer;
    }

    /**
     * @param CustomerInput $value
     */
    public function setCustomer(CustomerInput $value): self
    {
        $this->customer = $value;
        $this->_setField('customer');
        return $this;
    }

    /**
     * @return ?array<InvoiceItemInput>
     */
    public function getItems(): ?array
    {
        return $this->items;
    }

    /**
     * @param ?array<InvoiceItemInput> $value
     */
    public function setItems(?array $value = null): self
    {
        $this->items = $value;
        $this->_setField('items');
        return $this;
    }

    /**
     * @return ?value-of<InvoiceType>
     */
    public function getInvoiceType(): ?string
    {
        return $this->invoiceType;
    }

    /**
     * @param ?value-of<InvoiceType> $value
     */
    public function setInvoiceType(?string $value = null): self
    {
        $this->invoiceType = $value;
        $this->_setField('invoiceType');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getSector(): ?string
    {
        return $this->sector;
    }

    /**
     * @param ?string $value
     */
    public function setSector(?string $value = null): self
    {
        $this->sector = $value;
        $this->_setField('sector');
        return $this;
    }

    /**
     * @return ?array<string, mixed>
     */
    public function getData(): ?array
    {
        return $this->data;
    }

    /**
     * @param ?array<string, mixed> $value
     */
    public function setData(?array $value = null): self
    {
        $this->data = $value;
        $this->_setField('data');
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
     * @return ?string
     */
    public function getReferenceInvoiceId(): ?string
    {
        return $this->referenceInvoiceId;
    }

    /**
     * @param ?string $value
     */
    public function setReferenceInvoiceId(?string $value = null): self
    {
        $this->referenceInvoiceId = $value;
        $this->_setField('referenceInvoiceId');
        return $this;
    }

    /**
     * @return ?PaymentInput
     */
    public function getPayment(): ?PaymentInput
    {
        return $this->payment;
    }

    /**
     * @param ?PaymentInput $value
     */
    public function setPayment(?PaymentInput $value = null): self
    {
        $this->payment = $value;
        $this->_setField('payment');
        return $this;
    }

    /**
     * @return ?float
     */
    public function getTotal(): ?float
    {
        return $this->total;
    }

    /**
     * @param ?float $value
     */
    public function setTotal(?float $value = null): self
    {
        $this->total = $value;
        $this->_setField('total');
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
