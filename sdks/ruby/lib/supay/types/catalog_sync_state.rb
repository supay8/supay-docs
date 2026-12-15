# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class CatalogSyncState < Internal::Types::Model
      field :company_id, -> { String }, optional: true, nullable: false, api_name: "companyId"

      field :pos_id, -> { String }, optional: true, nullable: false, api_name: "posId"

      field :operation, -> { String }, optional: true, nullable: false

      field :status, -> { Supay::Types::CatalogSyncStateStatus }, optional: true, nullable: false

      field :rows_saved, -> { Integer }, optional: true, nullable: false, api_name: "rowsSaved"

      field :synced_at, -> { String }, optional: true, nullable: false, api_name: "syncedAt"

      field :error, -> { String }, optional: true, nullable: false
    end
  end
end
