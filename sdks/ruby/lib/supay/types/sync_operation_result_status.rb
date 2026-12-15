# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    module SyncOperationResultStatus
      extend Supay::Internal::Types::Enum

      SUCCESS = "SUCCESS"
      FAILED = "FAILED"
      EMPTY = "EMPTY"
    end
  end
end
