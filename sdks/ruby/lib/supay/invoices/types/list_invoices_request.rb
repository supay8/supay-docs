# frozen_string_literal: true

module Supay
  module Invoices
    module Types
      class ListInvoicesRequest < Internal::Types::Model
        field :pos_id, -> { String }, optional: true, nullable: false, api_name: "posId"

        field :status, -> { String }, optional: true, nullable: false

        field :q, -> { String }, optional: true, nullable: false

        field :from, -> { String }, optional: true, nullable: false

        field :to, -> { String }, optional: true, nullable: false

        field :limit, -> { Integer }, optional: true, nullable: false

        field :offset, -> { Integer }, optional: true, nullable: false
      end
    end
  end
end
