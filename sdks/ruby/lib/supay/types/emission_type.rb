# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    module EmissionType
      extend Supay::Internal::Types::Enum

      EN_LINEA = "EN_LINEA"
      MASIVA = "MASIVA"
      OFFLINE = "OFFLINE"
      CONTINGENCIA = "CONTINGENCIA"
    end
  end
end
