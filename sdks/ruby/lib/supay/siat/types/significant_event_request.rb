# frozen_string_literal: true

module Supay
  module Siat
    module Types
      class SignificantEventRequest < Internal::Types::Model
        field :pos_id, -> { String }, optional: false, nullable: false, api_name: "posId"

        field :codigo_motivo_evento, -> { Integer }, optional: false, nullable: false, api_name: "codigoMotivoEvento"

        field :descripcion, -> { String }, optional: false, nullable: false

        field :cufd_evento, -> { String }, optional: false, nullable: false, api_name: "cufdEvento"

        field :fecha_hora_inicio_evento, -> { String }, optional: false, nullable: false, api_name: "fechaHoraInicioEvento"

        field :fecha_hora_fin_evento, -> { String }, optional: false, nullable: false, api_name: "fechaHoraFinEvento"
      end
    end
  end
end
