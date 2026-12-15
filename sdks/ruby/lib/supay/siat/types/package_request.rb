# frozen_string_literal: true

module Supay
  module Siat
    module Types
      class PackageRequest < Internal::Types::Model
        field :pos_id, -> { String }, optional: false, nullable: false, api_name: "posId"

        field :invoice_ids, -> { Internal::Types::Array[String] }, optional: true, nullable: false, api_name: "invoiceIds"
      end
    end
  end
end
