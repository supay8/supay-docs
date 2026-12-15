# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    module ErrorBodyCode
      extend Supay::Internal::Types::Enum

      VALIDATION_ERROR = "VALIDATION_ERROR"
      NOT_FOUND = "NOT_FOUND"
      CONFLICT = "CONFLICT"
      UNAUTHORIZED = "UNAUTHORIZED"
      FORBIDDEN = "FORBIDDEN"
      SIAT_REJECTED = "SIAT_REJECTED"
      SIAT_UNAVAILABLE = "SIAT_UNAVAILABLE"
      INTERNAL = "INTERNAL"
      RATE_LIMITED = "RATE_LIMITED"
      METHOD_NOT_ALLOWED = "METHOD_NOT_ALLOWED"
    end
  end
end
