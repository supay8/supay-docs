# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class InvoiceItem < Internal::Types::Model
      field :id, -> { String }, optional: false, nullable: false

      field :code, -> { String }, optional: false, nullable: false

      field :description, -> { String }, optional: false, nullable: false

      field :codigo_actividad, -> { String }, optional: true, nullable: true, api_name: "codigoActividad"

      field :codigo_producto_sin, -> { Integer }, optional: true, nullable: true, api_name: "codigoProductoSin"

      field :unidad_medida, -> { Integer }, optional: true, nullable: true, api_name: "unidadMedida"

      field :quantity, -> { Float }, optional: false, nullable: false

      field :unit_price, -> { Float }, optional: false, nullable: false, api_name: "unitPrice"

      field :discount, -> { Float }, optional: false, nullable: false

      field :subtotal, -> { Float }, optional: false, nullable: false

      field :sector_data, -> { Internal::Types::Hash[String, Object] }, optional: true, nullable: false, api_name: "sectorData"
    end
  end
end
