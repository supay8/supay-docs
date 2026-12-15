# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    # Respuesta de POST /v1/siat/cuis. `fechaVigencia` es RFC3339.
    class CuisResult < Internal::Types::Model
      field :success, -> { Internal::Types::Boolean }, optional: false, nullable: false

      field :cuis, -> { String }, optional: false, nullable: false

      field :fecha_vigencia, -> { String }, optional: false, nullable: false, api_name: "fechaVigencia"

      field :mensajes, -> { Internal::Types::Array[Supay::Types::FiscalMessage] }, optional: true, nullable: false
    end
  end
end
