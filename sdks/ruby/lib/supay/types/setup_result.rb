# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SetupResult < Internal::Types::Model
      field :request_id, -> { String }, optional: true, nullable: false, api_name: "requestId"

      field :cuis, -> { Supay::Types::CuisResponse }, optional: true, nullable: false

      field :cufd, -> { Supay::Types::CufdRecord }, optional: true, nullable: false

      field :operations, -> { Internal::Types::Array[Supay::Types::SyncOperationResult] }, optional: true, nullable: false

      field :errors, -> { Internal::Types::Array[Supay::Types::SyncOperationError] }, optional: true, nullable: false

      field :readiness, -> { Supay::Types::CatalogReadiness }, optional: true, nullable: false
    end
  end
end
