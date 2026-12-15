# frozen_string_literal: true

module Supay
  module Pos
    module Types
      class CreatePosRequest < Internal::Types::Model
        field :branch_id, -> { String }, optional: false, nullable: false, api_name: "branchId"

        field :name, -> { String }, optional: false, nullable: false

        field :description, -> { String }, optional: false, nullable: false

        field :tipo_punto_venta, -> { Integer }, optional: true, nullable: false, api_name: "tipoPuntoVenta"

        field :is_active, -> { Internal::Types::Boolean }, optional: true, nullable: false, api_name: "isActive"
      end
    end
  end
end
