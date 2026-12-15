# frozen_string_literal: true

module Supay
  module Invoices
    module Types
      class GetInvoicesRequest < Internal::Types::Model
        field :id, -> { String }, optional: false, nullable: false

        field :include, -> { String }, optional: true, nullable: false
      end
    end
  end
end
