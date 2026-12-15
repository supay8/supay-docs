# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class InvoiceCustomer < Internal::Types::Model
      field :id, -> { String }, optional: false, nullable: false

      field :name, -> { String }, optional: false, nullable: false

      field :document_type, -> { Supay::Types::DocumentType }, optional: false, nullable: false, api_name: "documentType"

      field :document_number, -> { String }, optional: false, nullable: false, api_name: "documentNumber"

      field :complement, -> { String }, optional: true, nullable: true

      field :email, -> { String }, optional: true, nullable: true
    end
  end
end
