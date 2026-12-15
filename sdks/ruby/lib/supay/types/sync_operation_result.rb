# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SyncOperationResult < Internal::Types::Model
      field :operation, -> { String }, optional: false, nullable: false

      field :transaccion, -> { Internal::Types::Boolean }, optional: false, nullable: false

      field :codigos, -> { Integer }, optional: false, nullable: false

      field :status, -> { Supay::Types::SyncOperationResultStatus }, optional: false, nullable: false

      field :rows_saved, -> { Integer }, optional: false, nullable: false, api_name: "rowsSaved"

      field :fecha_hora, -> { String }, optional: true, nullable: false, api_name: "fechaHora"
    end
  end
end
