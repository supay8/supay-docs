# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class FiscalPackageResult < Internal::Types::Model
      field :transaccion, -> { Internal::Types::Boolean }, optional: true, nullable: false

      field :codigo_estado, -> { Integer }, optional: true, nullable: false, api_name: "codigoEstado"

      field :codigo_recepcion, -> { String }, optional: true, nullable: false, api_name: "codigoRecepcion"

      field :mensajes, -> { Internal::Types::Array[Supay::Types::FiscalMessage] }, optional: true, nullable: false

      field :archivo, -> { String }, optional: true, nullable: false

      field :hash_archivo, -> { String }, optional: true, nullable: false, api_name: "hashArchivo"

      field :cantidad_facturas, -> { Integer }, optional: true, nullable: false, api_name: "cantidadFacturas"

      field :cufs, -> { Internal::Types::Array[String] }, optional: true, nullable: false
    end
  end
end
