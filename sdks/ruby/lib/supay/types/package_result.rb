# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class PackageResult < Internal::Types::Model
      field :company, -> { Supay::Types::BatchCompany }, optional: true, nullable: false

      field :pos, -> { Supay::Types::BatchPointOfSale }, optional: true, nullable: false

      field :response, -> { Supay::Types::FiscalPackageResult }, optional: true, nullable: false

      field :batches, -> { Internal::Types::Array[Supay::Types::BatchResult] }, optional: true, nullable: false
    end
  end
end
