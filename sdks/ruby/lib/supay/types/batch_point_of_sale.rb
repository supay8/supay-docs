# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class BatchPointOfSale < Internal::Types::Model
      field :id, -> { String }, optional: true, nullable: false

      field :codigo_sucursal, -> { Integer }, optional: true, nullable: false, api_name: "codigoSucursal"

      field :codigo_punto_venta, -> { Integer }, optional: true, nullable: false, api_name: "codigoPuntoVenta"

      field :description, -> { String }, optional: true, nullable: false
    end
  end
end
