# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class ErrorDetail < Internal::Types::Model
      field :code, -> { Integer }, optional: true, nullable: false

      field :message, -> { String }, optional: true, nullable: false
    end
  end
end
