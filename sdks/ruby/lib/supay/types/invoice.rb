# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class Invoice < Internal::Types::Model
      field :id, -> { String }, optional: false, nullable: false

      field :company_id, -> { String }, optional: false, nullable: false, api_name: "companyId"

      field :customer_id, -> { String }, optional: false, nullable: false, api_name: "customerId"

      field :pos_id, -> { String }, optional: false, nullable: false, api_name: "posId"

      field :cufd_id, -> { String }, optional: true, nullable: false, api_name: "cufdId"

      field :contingency_event_id, -> { String }, optional: true, nullable: true, api_name: "contingencyEventId"

      field :ajusta_factura_id, -> { String }, optional: true, nullable: true, api_name: "ajustaFacturaId"

      field :invoice_number, -> { Integer }, optional: false, nullable: false, api_name: "invoiceNumber"

      field :status, -> { Supay::Types::InvoiceStatus }, optional: false, nullable: false

      field :cuf, -> { String }, optional: true, nullable: true

      field :subtotal, -> { Float }, optional: false, nullable: false

      field :discount, -> { Float }, optional: false, nullable: false

      field :total, -> { Float }, optional: false, nullable: false

      field :codigo_metodo_pago, -> { Integer }, optional: false, nullable: false, api_name: "codigoMetodoPago"

      field :codigo_moneda, -> { Integer }, optional: false, nullable: false, api_name: "codigoMoneda"

      field :tipo_cambio, -> { Float }, optional: false, nullable: false, api_name: "tipoCambio"

      field :codigo_documento_sector, -> { Integer }, optional: false, nullable: false, api_name: "codigoDocumentoSector"

      field :codigo_tipo_factura, -> { Integer }, optional: false, nullable: false, api_name: "codigoTipoFactura"

      field :layout, -> { String }, optional: true, nullable: false

      field :modalidad, -> { Integer }, optional: false, nullable: false

      field :nombre_estudiante, -> { String }, optional: true, nullable: true, api_name: "nombreEstudiante"

      field :periodo_facturado, -> { String }, optional: true, nullable: true, api_name: "periodoFacturado"

      field :sector_data, -> { Internal::Types::Hash[String, Object] }, optional: true, nullable: false, api_name: "sectorData"

      field :emission_type, -> { Supay::Types::EmissionType }, optional: false, nullable: false, api_name: "emissionType"

      field :issue_date, -> { String }, optional: false, nullable: false, api_name: "issueDate"

      field :motivo_anulacion, -> { Integer }, optional: true, nullable: true, api_name: "motivoAnulacion"

      field :fecha_anulacion, -> { String }, optional: true, nullable: true, api_name: "fechaAnulacion"

      field :siat_reception_code, -> { String }, optional: true, nullable: true, api_name: "siatReceptionCode"

      field :siat_mensajes, -> { Internal::Types::Array[Supay::Types::SiatMensaje] }, optional: true, nullable: false, api_name: "siatMensajes"

      field :customer, -> { Supay::Types::InvoiceCustomer }, optional: false, nullable: false

      field :items, -> { Internal::Types::Array[Supay::Types::InvoiceItem] }, optional: false, nullable: false

      field :created_at, -> { String }, optional: false, nullable: false, api_name: "createdAt"

      field :company, -> { Supay::Types::Company }, optional: true, nullable: false

      field :pos, -> { Supay::Types::PointOfSale }, optional: true, nullable: false

      field :cufd_record, -> { Supay::Types::CufdRecord }, optional: true, nullable: false, api_name: "cufdRecord"

      field :xml, -> { String }, optional: true, nullable: true

      field :xml_hash, -> { String }, optional: true, nullable: true, api_name: "xmlHash"

      field :archivo, -> { String }, optional: true, nullable: false

      field :hash_archivo, -> { String }, optional: true, nullable: false, api_name: "hashArchivo"
    end
  end
end
