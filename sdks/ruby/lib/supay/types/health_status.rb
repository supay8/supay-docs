# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class HealthStatus < Internal::Types::Model
      field :status, -> { String }, optional: false, nullable: false

      field :message, -> { String }, optional: false, nullable: false
    end
  end
end
