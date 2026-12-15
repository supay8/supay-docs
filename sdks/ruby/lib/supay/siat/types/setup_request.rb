# frozen_string_literal: true

module Supay
  module Siat
    module Types
      class SetupRequest < Internal::Types::Model
        field :pos_id, -> { String }, optional: false, nullable: false, api_name: "posId"
      end
    end
  end
end
