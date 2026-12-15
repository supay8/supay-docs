# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class InvoiceList < Internal::Types::Model
      field :items, -> { Internal::Types::Array[Supay::Types::Invoice] }, optional: true, nullable: false

      field :total, -> { Integer }, optional: true, nullable: false

      field :limit, -> { Integer }, optional: true, nullable: false

      field :offset, -> { Integer }, optional: true, nullable: false
    end
  end
end
