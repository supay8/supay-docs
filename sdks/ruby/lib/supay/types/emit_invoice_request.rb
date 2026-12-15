# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    # Datos de la venta. Supay completa emisor, número, CUF y totales.
    class EmitInvoiceRequest < Internal::Types::Model
      field :pos_id, -> { String }, optional: false, nullable: false, api_name: "posId"

      field :customer, -> { Supay::Types::CustomerInput }, optional: false, nullable: false

      field :items, -> { Internal::Types::Array[Supay::Types::InvoiceItemInput] }, optional: true, nullable: false

      field :invoice_type, -> { Supay::Types::InvoiceType }, optional: true, nullable: false, api_name: "invoiceType"

      field :sector, -> { String }, optional: true, nullable: false

      field :data, -> { Internal::Types::Hash[String, Object] }, optional: true, nullable: false

      field :layout, -> { String }, optional: true, nullable: false

      field :reference_invoice_id, -> { String }, optional: true, nullable: false, api_name: "referenceInvoiceId"

      field :payment, -> { Supay::Types::PaymentInput }, optional: true, nullable: false

      field :total, -> { Float }, optional: true, nullable: false
    end
  end
end
