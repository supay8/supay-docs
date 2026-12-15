# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    # CUIS embebido en SetupResult (solo si se solicitó uno nuevo).
    class CuisResponse < Internal::Types::Model
      field :codigo, -> { String }, optional: true, nullable: false

      field :fecha_vigencia, -> { String }, optional: true, nullable: false, api_name: "fechaVigencia"

      field :transaccion, -> { Internal::Types::Boolean }, optional: true, nullable: false

      field :mensajes, -> { Internal::Types::Array[Supay::Types::FiscalMessage] }, optional: true, nullable: false
    end
  end
end
