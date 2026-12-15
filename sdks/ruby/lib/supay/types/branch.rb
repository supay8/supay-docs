# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class Branch < Internal::Types::Model
      field :id, -> { String }, optional: true, nullable: false

      field :company_id, -> { String }, optional: true, nullable: false, api_name: "companyId"

      field :codigo_sucursal, -> { Integer }, optional: true, nullable: false, api_name: "codigoSucursal"

      field :name, -> { String }, optional: true, nullable: false

      field :address, -> { String }, optional: true, nullable: false

      field :active, -> { Internal::Types::Boolean }, optional: true, nullable: false

      field :created_at, -> { String }, optional: true, nullable: false, api_name: "createdAt"
    end
  end
end
