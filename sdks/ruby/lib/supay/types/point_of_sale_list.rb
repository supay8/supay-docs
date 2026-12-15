# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    # Lista no paginada; `total` es la cantidad de puntos de venta.
    class PointOfSaleList < Internal::Types::Model
      field :items, -> { Internal::Types::Array[Supay::Types::PointOfSale] }, optional: true, nullable: false

      field :total, -> { Integer }, optional: true, nullable: false
    end
  end
end
