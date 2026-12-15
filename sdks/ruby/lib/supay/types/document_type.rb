# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    module DocumentType
      extend Supay::Internal::Types::Enum

      CI = "CI"
      CEX = "CEX"
      PAS = "PAS"
      NIT = "NIT"
      OD = "OD"
    end
  end
end
