# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class CufdRecord < Internal::Types::Model
      field :id, -> { String }, optional: true, nullable: false

      field :pos_id, -> { String }, optional: true, nullable: false, api_name: "posId"

      field :cufd, -> { String }, optional: true, nullable: false

      field :control_code, -> { String }, optional: true, nullable: false, api_name: "controlCode"

      field :direccion, -> { String }, optional: true, nullable: false

      field :codigo_qr, -> { String }, optional: true, nullable: true, api_name: "codigoQr"

      field :valid_from, -> { String }, optional: true, nullable: false, api_name: "validFrom"

      field :valid_to, -> { String }, optional: true, nullable: false, api_name: "validTo"

      field :active, -> { Internal::Types::Boolean }, optional: true, nullable: false

      field :created_at, -> { String }, optional: true, nullable: false, api_name: "createdAt"
    end
  end
end
