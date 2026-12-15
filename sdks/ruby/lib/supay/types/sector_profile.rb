# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SectorProfile < Internal::Types::Model
      field :codigo, -> { Integer }, optional: false, nullable: false

      field :nombre, -> { String }, optional: false, nullable: false

      field :estado, -> { String }, optional: false, nullable: false

      field :tipo_documento, -> { Integer }, optional: false, nullable: false, api_name: "tipoDocumento"

      field :operacion, -> { String }, optional: false, nullable: false

      field :fachada, -> { String }, optional: false, nullable: false

      field :layout, -> { String }, optional: true, nullable: false

      field :modalidades, -> { Internal::Types::Array[Integer] }, optional: true, nullable: false

      field :soportado, -> { Internal::Types::Boolean }, optional: false, nullable: false

      field :tiene_builder, -> { Internal::Types::Boolean }, optional: false, nullable: false, api_name: "tieneBuilder"

      field :emision_individual, -> { Internal::Types::Boolean }, optional: false, nullable: false, api_name: "emisionIndividual"

      field :emision_masiva, -> { Internal::Types::Boolean }, optional: false, nullable: false, api_name: "emisionMasiva"

      field :requiere_archivo, -> { Internal::Types::Boolean }, optional: false, nullable: false, api_name: "requiereArchivo"

      field :con_detalle, -> { Internal::Types::Boolean }, optional: false, nullable: false, api_name: "conDetalle"

      field :detalle_unico, -> { Internal::Types::Boolean }, optional: false, nullable: false, api_name: "detalleUnico"

      field :monto_sujeto_iva_cero, -> { Internal::Types::Boolean }, optional: false, nullable: false, api_name: "montoSujetoIvaCero"

      field :es_ajuste, -> { Internal::Types::Boolean }, optional: false, nullable: false, api_name: "esAjuste"

      field :habilitado, -> { Internal::Types::Boolean }, optional: true, nullable: true

      field :campos_datos_sector, -> { Internal::Types::Array[Supay::Types::SectorField] }, optional: false, nullable: false, api_name: "camposDatosSector"

      field :campos_datos_sector_detalle, -> { Internal::Types::Array[Supay::Types::SectorField] }, optional: true, nullable: false, api_name: "camposDatosSectorDetalle"
    end
  end
end
