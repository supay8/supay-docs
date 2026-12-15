# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class EmisionBootstrapResult < Internal::Types::Model
      field :actividades, -> { Internal::Types::Array[Supay::Types::SiatActividad] }, optional: false, nullable: false

      field :documentos_sector, -> { Internal::Types::Array[Supay::Types::DocumentoSectorItem] }, optional: false, nullable: false, api_name: "documentosSector"

      field :leyendas, -> { Internal::Types::Array[Supay::Types::SiatLeyenda] }, optional: false, nullable: false

      field :tipos_moneda, -> { Internal::Types::Array[Supay::Types::CatalogCodigoDesc] }, optional: false, nullable: false, api_name: "tiposMoneda"

      field :metodos_pago, -> { Internal::Types::Array[Supay::Types::CatalogCodigoDesc] }, optional: false, nullable: false, api_name: "metodosPago"

      field :unidades_medida, -> { Internal::Types::Array[Supay::Types::CatalogCodigoDesc] }, optional: false, nullable: false, api_name: "unidadesMedida"

      field :tipos_documento_identidad, -> { Internal::Types::Array[Supay::Types::CatalogCodigoDesc] }, optional: false, nullable: false, api_name: "tiposDocumentoIdentidad"

      field :motivos_anulacion, -> { Internal::Types::Array[Supay::Types::CatalogCodigoDesc] }, optional: false, nullable: false, api_name: "motivosAnulacion"
    end
  end
end
