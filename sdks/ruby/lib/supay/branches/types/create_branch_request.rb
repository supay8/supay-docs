# frozen_string_literal: true

module Supay
  module Branches
    module Types
      class CreateBranchRequest < Internal::Types::Model
        field :company_id, -> { String }, optional: false, nullable: false, api_name: "companyId"

        field :codigo_sucursal, -> { Integer }, optional: true, nullable: false, api_name: "codigoSucursal"

        field :name, -> { String }, optional: false, nullable: false

        field :address, -> { String }, optional: true, nullable: false
      end
    end
  end
end
