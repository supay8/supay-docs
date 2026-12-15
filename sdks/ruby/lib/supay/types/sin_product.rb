# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SinProduct < Internal::Types::Model
      field :id, -> { String }, optional: false, nullable: false

      field :company_id, -> { String }, optional: false, nullable: false, api_name: "companyId"

      field :codigo_producto_sin, -> { Integer }, optional: false, nullable: false, api_name: "codigoProductoSin"

      field :codigo_actividad, -> { String }, optional: false, nullable: false, api_name: "codigoActividad"

      field :descripcion, -> { String }, optional: false, nullable: false

      field :active, -> { Internal::Types::Boolean }, optional: false, nullable: false

      field :synced_at, -> { String }, optional: true, nullable: false, api_name: "syncedAt"

      field :created_at, -> { String }, optional: true, nullable: false, api_name: "createdAt"

      field :updated_at, -> { String }, optional: true, nullable: false, api_name: "updatedAt"
    end
  end
end
