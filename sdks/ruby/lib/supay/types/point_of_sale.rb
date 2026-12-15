# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class PointOfSale < Internal::Types::Model
      field :id, -> { String }, optional: true, nullable: false

      field :company_id, -> { String }, optional: true, nullable: false, api_name: "companyId"

      field :branch_id, -> { String }, optional: true, nullable: false, api_name: "branchId"

      field :codigo_sucursal, -> { Integer }, optional: true, nullable: false, api_name: "codigoSucursal"

      field :codigo_punto_venta, -> { Integer }, optional: true, nullable: false, api_name: "codigoPuntoVenta"

      field :name, -> { String }, optional: true, nullable: false

      field :description, -> { String }, optional: true, nullable: false

      field :tipo_punto_venta, -> { Integer }, optional: true, nullable: false, api_name: "tipoPuntoVenta"

      field :cuis, -> { String }, optional: true, nullable: true

      field :is_active, -> { Internal::Types::Boolean }, optional: true, nullable: false, api_name: "isActive"

      field :created_at, -> { String }, optional: true, nullable: false, api_name: "createdAt"
    end
  end
end
