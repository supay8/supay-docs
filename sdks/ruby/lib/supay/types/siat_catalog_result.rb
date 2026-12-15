# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SiatCatalogResult < Internal::Types::Model
      field :tipo, -> { String }, optional: false, nullable: false

      field :cantidad, -> { Integer }, optional: false, nullable: false

      field :items, -> { Internal::Types::Array[Object] }, optional: false, nullable: false
    end
  end
end
