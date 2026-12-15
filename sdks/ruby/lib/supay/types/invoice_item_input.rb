# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    # Una línea de la factura.
    class InvoiceItemInput < Internal::Types::Model
      field :sku, -> { String }, optional: false, nullable: false

      field :description, -> { String }, optional: false, nullable: false

      field :codigo_actividad, -> { String }, optional: true, nullable: false, api_name: "codigoActividad"

      field :codigo_producto_sin, -> { Integer }, optional: false, nullable: false, api_name: "codigoProductoSin"

      field :unidad_medida, -> { Integer }, optional: false, nullable: false, api_name: "unidadMedida"

      field :quantity, -> { Float }, optional: false, nullable: false

      field :price, -> { Float }, optional: false, nullable: false

      field :discount, -> { Float }, optional: true, nullable: false

      field :data, -> { Internal::Types::Hash[String, Object] }, optional: true, nullable: false
    end
  end
end
