# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SiatLeyenda < Internal::Types::Model
      field :codigo_actividad, -> { String }, optional: true, nullable: false, api_name: "codigoActividad"

      field :descripcion_leyenda, -> { String }, optional: true, nullable: false, api_name: "descripcionLeyenda"
    end
  end
end
