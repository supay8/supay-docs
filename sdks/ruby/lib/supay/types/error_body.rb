# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    # Decide en tu código con `code`; `message`, `accion` y `sugerencias` son texto para personas.
    class ErrorBody < Internal::Types::Model
      field :code, -> { Supay::Types::ErrorBodyCode }, optional: false, nullable: false

      field :reason, -> { String }, optional: true, nullable: false

      field :message, -> { String }, optional: false, nullable: false

      field :field, -> { String }, optional: true, nullable: false

      field :operation, -> { String }, optional: true, nullable: false

      field :accion, -> { String }, optional: true, nullable: false

      field :sugerencias, -> { Internal::Types::Array[String] }, optional: true, nullable: false

      field :invoice_id, -> { String }, optional: true, nullable: false, api_name: "invoiceId"

      field :retryable, -> { Internal::Types::Boolean }, optional: true, nullable: false

      field :request_id, -> { String }, optional: true, nullable: false, api_name: "requestId"

      field :details, -> { Internal::Types::Array[Supay::Types::ErrorDetail] }, optional: true, nullable: false
    end
  end
end
