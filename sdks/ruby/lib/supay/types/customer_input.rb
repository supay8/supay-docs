# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    # Cliente de la factura. Envíalo completo en cada factura; Supay lo reconoce por su documento.
    class CustomerInput < Internal::Types::Model
      field :document_type, -> { Supay::Types::DocumentType }, optional: true, nullable: false, api_name: "documentType"

      field :document_number, -> { String }, optional: false, nullable: false, api_name: "documentNumber"

      field :complement, -> { String }, optional: true, nullable: false

      field :name, -> { String }, optional: false, nullable: false

      field :email, -> { String }, optional: true, nullable: false
    end
  end
end
