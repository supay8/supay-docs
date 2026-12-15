# frozen_string_literal: true

module Supay
  module Invoices
    module Types
      class RevertAnnulInvoicesRequest < Internal::Types::Model
        field :id, -> { String }, optional: false, nullable: false
      end
    end
  end
end
