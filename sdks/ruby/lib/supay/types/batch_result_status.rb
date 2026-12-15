# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    module BatchResultStatus
      extend Supay::Internal::Types::Enum

      SENT = "SENT"
      ACCEPTED = "ACCEPTED"
      REJECTED = "REJECTED"
      PENDING_VALIDATION = "PENDING_VALIDATION"
    end
  end
end
