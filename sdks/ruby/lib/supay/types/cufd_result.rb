# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    # Respuesta de POST /v1/siat/cufd. `fechaVigencia` es RFC3339.
    class CufdResult < Internal::Types::Model
      field :success, -> { Internal::Types::Boolean }, optional: false, nullable: false

      field :cufd, -> { String }, optional: false, nullable: false

      field :fecha_vigencia, -> { String }, optional: false, nullable: false, api_name: "fechaVigencia"

      field :codigo_control, -> { String }, optional: false, nullable: false, api_name: "codigoControl"

      field :direccion, -> { String }, optional: true, nullable: false

      field :codigo_qr, -> { String }, optional: true, nullable: true, api_name: "codigoQr"

      field :mensajes, -> { Internal::Types::Array[Supay::Types::FiscalMessage] }, optional: true, nullable: false
    end
  end
end
