# frozen_string_literal: true

module Supay
  module Pos
    module Types
      class UpdatePosRequest < Internal::Types::Model
        field :id, -> { String }, optional: false, nullable: false

        field :name, -> { String }, optional: true, nullable: false

        field :description, -> { String }, optional: true, nullable: false

        field :branch_id, -> { String }, optional: true, nullable: false, api_name: "branchId"

        field :tipo_punto_venta, -> { Integer }, optional: true, nullable: false, api_name: "tipoPuntoVenta"

        field :is_active, -> { Internal::Types::Boolean }, optional: true, nullable: false, api_name: "isActive"
      end
    end
  end
end
