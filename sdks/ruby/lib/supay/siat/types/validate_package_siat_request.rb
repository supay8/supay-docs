# frozen_string_literal: true

module Supay
  module Siat
    module Types
      class ValidatePackageSiatRequest < Internal::Types::Model
        field :batch_id, -> { String }, optional: false, nullable: false, api_name: "batchId"
      end
    end
  end
end
