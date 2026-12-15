# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SignificantEventResult < Internal::Types::Model
      field :company, -> { Supay::Types::BatchCompany }, optional: true, nullable: false

      field :pos, -> { Supay::Types::BatchPointOfSale }, optional: true, nullable: false

      field :response, -> { Supay::Types::FiscalEventResult }, optional: true, nullable: false
    end
  end
end
