# frozen_string_literal: true

module Supay
  module Invoices
    module Types
      class AnnulRequest < Internal::Types::Model
        field :id, -> { String }, optional: false, nullable: false

        field :codigo_motivo, -> { Integer }, optional: true, nullable: false, api_name: "codigoMotivo"
      end
    end
  end
end
