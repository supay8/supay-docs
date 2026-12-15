# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class CatalogCodigoDesc < Internal::Types::Model
      field :codigo, -> { Integer }, optional: false, nullable: false

      field :descripcion, -> { String }, optional: false, nullable: false
    end
  end
end
