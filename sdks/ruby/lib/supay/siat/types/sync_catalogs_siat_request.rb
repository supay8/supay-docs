# frozen_string_literal: true

module Supay
  module Siat
    module Types
      class SyncCatalogsSiatRequest < Internal::Types::Model
        field :pos_id, -> { String }, optional: false, nullable: false, api_name: "posId"

        field :operation, -> { String }, optional: true, nullable: false
      end
    end
  end
end
