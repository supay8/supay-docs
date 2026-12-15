# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    module InvoiceType
      extend Supay::Internal::Types::Enum

      SALE = "sale"
      EDUCATION = "education"
      CREDIT_NOTE = "credit_note"
      DEBIT_NOTE = "debit_note"
    end
  end
end
