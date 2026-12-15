# frozen_string_literal: true

module Supay
  module Pos
    module Types
      class ListPosRequest < Internal::Types::Model
        field :company_id, -> { String }, optional: true, nullable: false, api_name: "companyId"
      end
    end
  end
end
