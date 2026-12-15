<?php

namespace Supay\Types;

use Supay\Core\Json\JsonSerializableType;
use Supay\Core\Json\JsonProperty;
use Supay\Core\Types\ArrayType;

/**
 * Decide en tu código con `code`; `message`, `accion` y `sugerencias` son texto para personas.
 */
class ErrorBody extends JsonSerializableType
{
    /**
     * @var value-of<ErrorBodyCode> $code Categoría estable del error.
     */
    #[JsonProperty('code')]
    private string $code;

    /**
     * @var ?string $reason Motivo específico, por ejemplo `CATALOG_NOT_READY`. Igual a `code` si no hay uno más preciso.
     */
    #[JsonProperty('reason')]
    private ?string $reason;

    /**
     * @var string $message Explicación legible. Puede cambiar; no la compares en tu código.
     */
    #[JsonProperty('message')]
    private string $message;

    /**
     * @var ?string $field Campo que debes corregir, por ejemplo `items[0].sku`.
     */
    #[JsonProperty('field')]
    private ?string $field;

    /**
     * @var ?string $operation Operación que falló, cuando se conoce.
     */
    #[JsonProperty('operation')]
    private ?string $operation;

    /**
     * @var ?string $accion Siguiente paso recomendado.
     */
    #[JsonProperty('accion')]
    private ?string $accion;

    /**
     * @var ?array<string> $sugerencias Comprobaciones sugeridas.
     */
    #[JsonProperty('sugerencias'), ArrayType(['string'])]
    private ?array $sugerencias;

    /**
     * @var ?string $invoiceId Si aparece, la factura ya existe. Consulta este ID en lugar de emitir otra.
     */
    #[JsonProperty('invoiceId')]
    private ?string $invoiceId;

    /**
     * @var ?bool $retryable `true` si el problema es temporal. En operaciones fiscales, consulta el estado antes de repetir.
     */
    #[JsonProperty('retryable')]
    private ?bool $retryable;

    /**
     * @var ?string $requestId Referencia de la solicitud (cabecera `X-Request-ID`) para soporte.
     */
    #[JsonProperty('requestId')]
    private ?string $requestId;

    /**
     * @var ?array<ErrorDetail> $details Mensajes del SIAT cuando rechaza el documento.
     */
    #[JsonProperty('details'), ArrayType([ErrorDetail::class])]
    private ?array $details;

    /**
     * @param array{
     *   code: value-of<ErrorBodyCode>,
     *   message: string,
     *   reason?: ?string,
     *   field?: ?string,
     *   operation?: ?string,
     *   accion?: ?string,
     *   sugerencias?: ?array<string>,
     *   invoiceId?: ?string,
     *   retryable?: ?bool,
     *   requestId?: ?string,
     *   details?: ?array<ErrorDetail>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->code = $values['code'];
        $this->reason = $values['reason'] ?? null;
        $this->message = $values['message'];
        $this->field = $values['field'] ?? null;
        $this->operation = $values['operation'] ?? null;
        $this->accion = $values['accion'] ?? null;
        $this->sugerencias = $values['sugerencias'] ?? null;
        $this->invoiceId = $values['invoiceId'] ?? null;
        $this->retryable = $values['retryable'] ?? null;
        $this->requestId = $values['requestId'] ?? null;
        $this->details = $values['details'] ?? null;
    }

    /**
     * @return value-of<ErrorBodyCode>
     */
    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * @param value-of<ErrorBodyCode> $value
     */
    public function setCode(string $value): self
    {
        $this->code = $value;
        $this->_setField('code');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }

    /**
     * @param ?string $value
     */
    public function setReason(?string $value = null): self
    {
        $this->reason = $value;
        $this->_setField('reason');
        return $this;
    }

    /**
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @param string $value
     */
    public function setMessage(string $value): self
    {
        $this->message = $value;
        $this->_setField('message');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getField(): ?string
    {
        return $this->field;
    }

    /**
     * @param ?string $value
     */
    public function setField(?string $value = null): self
    {
        $this->field = $value;
        $this->_setField('field');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getOperation(): ?string
    {
        return $this->operation;
    }

    /**
     * @param ?string $value
     */
    public function setOperation(?string $value = null): self
    {
        $this->operation = $value;
        $this->_setField('operation');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getAccion(): ?string
    {
        return $this->accion;
    }

    /**
     * @param ?string $value
     */
    public function setAccion(?string $value = null): self
    {
        $this->accion = $value;
        $this->_setField('accion');
        return $this;
    }

    /**
     * @return ?array<string>
     */
    public function getSugerencias(): ?array
    {
        return $this->sugerencias;
    }

    /**
     * @param ?array<string> $value
     */
    public function setSugerencias(?array $value = null): self
    {
        $this->sugerencias = $value;
        $this->_setField('sugerencias');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getInvoiceId(): ?string
    {
        return $this->invoiceId;
    }

    /**
     * @param ?string $value
     */
    public function setInvoiceId(?string $value = null): self
    {
        $this->invoiceId = $value;
        $this->_setField('invoiceId');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getRetryable(): ?bool
    {
        return $this->retryable;
    }

    /**
     * @param ?bool $value
     */
    public function setRetryable(?bool $value = null): self
    {
        $this->retryable = $value;
        $this->_setField('retryable');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getRequestId(): ?string
    {
        return $this->requestId;
    }

    /**
     * @param ?string $value
     */
    public function setRequestId(?string $value = null): self
    {
        $this->requestId = $value;
        $this->_setField('requestId');
        return $this;
    }

    /**
     * @return ?array<ErrorDetail>
     */
    public function getDetails(): ?array
    {
        return $this->details;
    }

    /**
     * @param ?array<ErrorDetail> $value
     */
    public function setDetails(?array $value = null): self
    {
        $this->details = $value;
        $this->_setField('details');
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
