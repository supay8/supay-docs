# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SiatMensaje < Internal::Types::Model
      field :codigo, -> { Integer }, optional: true, nullable: false

      field :descripcion, -> { String }, optional: true, nullable: false
    end
  end
end
