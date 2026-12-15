# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class ErrorEnvelope < Internal::Types::Model
      field :error, -> { Supay::Types::ErrorBody }, optional: false, nullable: false
    end
  end
end
