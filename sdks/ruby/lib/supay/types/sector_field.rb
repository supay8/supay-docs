# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SectorField < Internal::Types::Model
      field :json, -> { String }, optional: false, nullable: false

      field :requerido, -> { Internal::Types::Boolean }, optional: false, nullable: false

      field :tipo, -> { String }, optional: false, nullable: false

      field :etiqueta, -> { String }, optional: true, nullable: false

      field :ejemplo, -> { String }, optional: true, nullable: false
    end
  end
end
