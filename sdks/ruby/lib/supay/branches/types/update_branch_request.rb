# frozen_string_literal: true

module Supay
  module Branches
    module Types
      class UpdateBranchRequest < Internal::Types::Model
        field :id, -> { String }, optional: false, nullable: false

        field :codigo_sucursal, -> { Integer }, optional: true, nullable: false, api_name: "codigoSucursal"

        field :name, -> { String }, optional: true, nullable: false

        field :address, -> { String }, optional: true, nullable: false

        field :active, -> { Internal::Types::Boolean }, optional: true, nullable: false
      end
    end
  end
end
