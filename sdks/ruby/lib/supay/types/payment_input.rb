# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    # Forma de pago. Si se omite, efectivo en bolivianos (1, 1, 1). Si se envía, incluye los tres campos.
    class PaymentInput < Internal::Types::Model
      field :method_code, -> { Integer }, optional: false, nullable: false, api_name: "methodCode"

      field :currency_code, -> { Integer }, optional: false, nullable: false, api_name: "currencyCode"

      field :exchange_rate, -> { Float }, optional: false, nullable: false, api_name: "exchangeRate"
    end
  end
end
