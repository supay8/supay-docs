# frozen_string_literal: true

module Supay
  module Catalogs
    module Types
      class SearchProductsCatalogsRequest < Internal::Types::Model
        field :company_id, -> { String }, optional: false, nullable: false, api_name: "companyId"

        field :codigo_actividad, -> { String }, optional: true, nullable: false, api_name: "codigoActividad"

        field :q, -> { String }, optional: true, nullable: false

        field :limit, -> { Integer }, optional: true, nullable: false

        field :offset, -> { Integer }, optional: true, nullable: false
      end
    end
  end
end
