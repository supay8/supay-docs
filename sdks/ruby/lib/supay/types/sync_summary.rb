# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SyncSummary < Internal::Types::Model
      field :request_id, -> { String }, optional: true, nullable: false, api_name: "requestId"

      field :success, -> { Internal::Types::Boolean }, optional: true, nullable: false

      field :company_id, -> { String }, optional: true, nullable: false, api_name: "companyId"

      field :pos_id, -> { String }, optional: true, nullable: false, api_name: "posId"

      field :operations, -> { Internal::Types::Array[Supay::Types::SyncOperationResult] }, optional: true, nullable: false

      field :errors, -> { Internal::Types::Array[Supay::Types::SyncOperationError] }, optional: true, nullable: false

      field :readiness, -> { Supay::Types::CatalogReadiness }, optional: true, nullable: false
    end
  end
end
