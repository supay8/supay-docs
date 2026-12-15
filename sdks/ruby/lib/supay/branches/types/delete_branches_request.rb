# frozen_string_literal: true

module Supay
  module Branches
    module Types
      class DeleteBranchesRequest < Internal::Types::Model
        field :id, -> { String }, optional: false, nullable: false
      end
    end
  end
end
