# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    module InvoiceStatus
      extend Supay::Internal::Types::Enum

      PENDING = "PENDING"
      SENDING = "SENDING"
      SENT = "SENT"
      ACCEPTED = "ACCEPTED"
      OBSERVED = "OBSERVED"
      OFFLINE = "OFFLINE"
      REJECTED = "REJECTED"
      CANCELLED = "CANCELLED"
    end
  end
end
