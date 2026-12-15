# frozen_string_literal: true

module Supay
  module Siat
    module Types
      class GetCatalogSiatRequest < Internal::Types::Model
        field :tipo, -> { String }, optional: false, nullable: false
      end
    end
  end
end
