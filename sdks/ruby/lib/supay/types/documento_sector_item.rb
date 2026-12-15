# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class DocumentoSectorItem < Internal::Types::Model
      field :codigo_actividad, -> { String }, optional: false, nullable: false, api_name: "codigoActividad"

      field :codigo_documento_sector, -> { Integer }, optional: false, nullable: false, api_name: "codigoDocumentoSector"

      field :tipo_documento_sector, -> { String }, optional: false, nullable: false, api_name: "tipoDocumentoSector"

      field :nombre, -> { String }, optional: true, nullable: false
    end
  end
end
