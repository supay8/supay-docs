# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class BatchCompany < Internal::Types::Model
      field :id, -> { String }, optional: true, nullable: false

      field :nit, -> { String }, optional: true, nullable: false

      field :business_name, -> { String }, optional: true, nullable: false, api_name: "businessName"
    end
  end
end
