# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class FiscalEventResult < Internal::Types::Model
      field :transaccion, -> { Internal::Types::Boolean }, optional: true, nullable: false

      field :codigo_recepcion, -> { String }, optional: true, nullable: false, api_name: "codigoRecepcion"

      field :mensajes, -> { Internal::Types::Array[Supay::Types::FiscalMessage] }, optional: true, nullable: false
    end
  end
end
