# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class ProductosSinResult < Internal::Types::Model
      field :items, -> { Internal::Types::Array[Supay::Types::SinProduct] }, optional: false, nullable: false

      field :limit, -> { Integer }, optional: false, nullable: false

      field :offset, -> { Integer }, optional: false, nullable: false

      field :total, -> { Integer }, optional: false, nullable: false
    end
  end
end
