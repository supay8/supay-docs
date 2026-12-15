# frozen_string_literal: true

module Supay
  module Pos
    module Types
      class DeletePosRequest < Internal::Types::Model
        field :id, -> { String }, optional: false, nullable: false
      end
    end
  end
end
