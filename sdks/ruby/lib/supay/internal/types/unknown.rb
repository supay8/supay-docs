# frozen_string_literal: true

module Supay
  module Internal
    module Types
      module Unknown
        include Supay::Internal::Types::Type

        def coerce(value)
          value
        end
      end
    end
  end
end
