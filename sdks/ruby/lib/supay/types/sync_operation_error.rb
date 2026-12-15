# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class SyncOperationError < Internal::Types::Model
      field :problem, -> { Object }, optional: true, nullable: false

      field :operation, -> { String }, optional: false, nullable: false

      field :error, -> { String }, optional: false, nullable: false
    end
  end
end
