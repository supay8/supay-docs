# frozen_string_literal: true

module Supay
  module Catalogs
    class Client
      # @param client [Supay::Internal::Http::RawClient]
      #
      # @return [void]
      def initialize(client:)
        @client = client
      end

      # Indica si el punto de venta tiene todo listo para emitir (`ready`) y, si no, qué falta (`missing`).
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :company_id
      # @option params [String, nil] :pos_id
      #
      # @example
      #   client.catalogs.get_readiness(company_id: "companyId")
      #
      # @return [Supay::Types::CatalogReadiness]
      def get_readiness(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        query_params = {}
        query_params["posId"] = params[:pos_id] if params.key?(:pos_id)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/companies/#{URI.encode_uri_component(params[:company_id].to_s)}/catalogs/readiness",
          query: query_params,
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::CatalogReadiness.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            401 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Busca el `codigoProductoSin` que corresponde a lo que vendes.
      #
      # Returns a `Supay::Internal::OffsetItemIterator` that yields each `Supay::Types::SinProduct` in the `items` field
      # of every page, requesting pages as they are needed. Call `pages` on it to get each page as a
      # `Supay::Types::ProductosSinResult`, including its other fields.
      #
      # No request is sent by this call. The first page is requested when you start iterating (or call
      # `load_first_page`), so an API error is raised by the loop (or by `load_first_page`), not by this call.
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :company_id
      # @option params [String, nil] :codigo_actividad
      # @option params [String, nil] :q
      # @option params [Integer, nil] :limit
      # @option params [Integer, nil] :offset
      #
      # @example
      #   client.catalogs.search_products(company_id: "companyId")
      #
      # @return [Supay::Internal::OffsetItemIterator]
      def search_products(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        query_params = {}
        query_params["codigoActividad"] = params[:codigo_actividad] if params.key?(:codigo_actividad)
        query_params["q"] = params[:q] if params.key?(:q)
        query_params["limit"] = params[:limit] if params.key?(:limit)
        query_params["offset"] = params[:offset] if params.key?(:offset)

        Supay::Internal::OffsetItemIterator.new(
          initial_page: query_params["offset"],
          item_field: :items,
          has_next_field: nil,
          step: true
        ) do |next_page|
          query_params["offset"] = next_page
          request = Supay::Internal::JSON::Request.new(
            base_url: request_options[:base_url],
            method: "GET",
            path: "v1/companies/#{URI.encode_uri_component(params[:company_id].to_s)}/catalogs/productos-sin",
            query: query_params,
            request_options: request_options
          )
          begin
            response = @client.send(request)
          rescue Net::HTTPRequestTimeout
            raise Supay::Errors::TimeoutError
          end
          code = response.code.to_i
          if code.between?(200, 299)
            parsed_response = (response.body.to_s.empty? ? nil : Supay::Types::ProductosSinResult.load(response.body))
            [parsed_response, response]
          else
            error_class = Supay::Errors::ResponseError.subclass_for_code(code)
            error_types = {
              401 => Supay::Types::ErrorEnvelope
            }
            error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
            raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
          end
        end
      end

      # En una sola llamada: actividades, sectores, leyendas, monedas, métodos de pago,
      # unidades de medida, tipos de documento y motivos de anulación.
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :company_id
      # @option params [String, nil] :codigo_actividad
      #
      # @example
      #   client.catalogs.get_emission_bootstrap(company_id: "companyId")
      #
      # @return [Supay::Types::EmisionBootstrapResult]
      def get_emission_bootstrap(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        query_params = {}
        query_params["codigoActividad"] = params[:codigo_actividad] if params.key?(:codigo_actividad)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/companies/#{URI.encode_uri_component(params[:company_id].to_s)}/catalogs/emision-bootstrap",
          query: query_params,
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::EmisionBootstrapResult.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            401 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end
    end
  end
end
