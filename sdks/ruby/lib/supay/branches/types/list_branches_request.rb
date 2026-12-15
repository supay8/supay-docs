# frozen_string_literal: true

module Supay
  module Branches
    module Types
      class ListBranchesRequest < Internal::Types::Model
        field :company_id, -> { String }, optional: true, nullable: false, api_name: "companyId"
      end
    end
  end
end
