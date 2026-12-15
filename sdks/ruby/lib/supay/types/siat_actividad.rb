# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SiatActividad < Internal::Types::Model
      field :codigo_caeb, -> { String }, optional: false, nullable: false, api_name: "codigoCaeb"

      field :descripcion, -> { String }, optional: false, nullable: false

      field :tipo_actividad, -> { String }, optional: true, nullable: false, api_name: "tipoActividad"
    end
  end
end
