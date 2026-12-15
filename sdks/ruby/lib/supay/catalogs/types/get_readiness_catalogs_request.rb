# frozen_string_literal: true

module Supay
  module Catalogs
    module Types
      class GetReadinessCatalogsRequest < Internal::Types::Model
        field :company_id, -> { String }, optional: false, nullable: false, api_name: "companyId"

        field :pos_id, -> { String }, optional: true, nullable: false, api_name: "posId"
      end
    end
  end
end
