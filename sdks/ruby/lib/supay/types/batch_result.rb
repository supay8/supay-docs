# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class BatchResult < Internal::Types::Model
      field :batch_id, -> { String }, optional: true, nullable: false, api_name: "batchId"

      field :invoice_ids, -> { Internal::Types::Array[String] }, optional: true, nullable: false, api_name: "invoiceIds"

      field :status, -> { Supay::Types::BatchResultStatus }, optional: true, nullable: false

      field :response, -> { Supay::Types::FiscalPackageResult }, optional: true, nullable: false

      field :error, -> { String }, optional: true, nullable: false
    end
  end
end
