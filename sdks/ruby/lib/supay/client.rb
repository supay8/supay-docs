# frozen_string_literal: true

module Supay
  class Client
    # @param base_url [String, nil]
    # @param api_key [String]
    # @param max_retries [Integer]
    # @param timeout [Numeric]
    #
    # @return [void]
    def initialize(base_url: nil, api_key: ENV.fetch("SUPAY_API_KEY", nil), max_retries: 2, timeout: 60)
      @raw_client = Supay::Internal::Http::RawClient.new(
        base_url: base_url || Supay::Environment::PRODUCTION,
        headers: {
          "User-Agent" => "supay/0.1.0",
          "X-Fern-Language" => "Ruby",
          "X-API-Key" => api_key.to_s
        },
        max_retries: max_retries,
        timeout: timeout
      )
    end

    # @return [Supay::System::Client]
    def system
      @system ||= Supay::System::Client.new(client: @raw_client)
    end

    # @return [Supay::Branches::Client]
    def branches
      @branches ||= Supay::Branches::Client.new(client: @raw_client)
    end

    # @return [Supay::Pos::Client]
    def pos
      @pos ||= Supay::Pos::Client.new(client: @raw_client)
    end

    # @return [Supay::Siat::Client]
    def siat
      @siat ||= Supay::Siat::Client.new(client: @raw_client)
    end

    # @return [Supay::Catalogs::Client]
    def catalogs
      @catalogs ||= Supay::Catalogs::Client.new(client: @raw_client)
    end

    # @return [Supay::Invoices::Client]
    def invoices
      @invoices ||= Supay::Invoices::Client.new(client: @raw_client)
    end
  end
end
