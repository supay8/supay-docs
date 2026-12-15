# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    # Lista de requisitos faltantes para emitir. Además de las operaciones de
    # catálogo, `missing` puede incluir "certificate" (sin certificado P12
    # activo) o "certificate_expired" (certificado vencido).
    class CatalogReadiness < Internal::Types::Model
      field :ready, -> { Internal::Types::Boolean }, optional: false, nullable: false

      field :missing, -> { Internal::Types::Array[String] }, optional: true, nullable: false

      field :states, -> { Internal::Types::Array[Supay::Types::CatalogSyncState] }, optional: false, nullable: false
    end
  end
end
