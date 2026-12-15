# frozen_string_literal: true

module Supay
  module Branches
    class Client
      # @param client [Supay::Internal::Http::RawClient]
      #
      # @return [void]
      def initialize(client:)
        @client = client
      end

      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String, nil] :company_id
      #
      # @example
      #   client.branches.list
      #
      # @return [Supay::Types::BranchList]
      def list(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        query_params = {}
        query_params["companyId"] = params[:company_id] if params.key?(:company_id)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/branches",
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
          (response.body.to_s.empty? ? nil : Supay::Types::BranchList.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            401 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # @param request_options [Hash]
      # @param params [Supay::Branches::Types::CreateBranchRequest]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      #
      # @example
      #   client.branches.create(
      #     company_id: "companyId",
      #     name: "name"
      #   )
      #
      # @return [Supay::Types::Branch]
      def create(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/branches",
          body: Supay::Branches::Types::CreateBranchRequest.new(params).to_h,
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::Branch.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :id
      #
      # @example
      #   client.branches.get(id: "id")
      #
      # @return [Supay::Types::Branch]
      def get(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/branches/#{URI.encode_uri_component(params[:id].to_s)}",
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::Branch.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            401 => Supay::Types::ErrorEnvelope,
            404 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # @param request_options [Hash]
      # @param params [Supay::Branches::Types::UpdateBranchRequest]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :id
      #
      # @example
      #   client.branches.update(id: "id")
      #
      # @return [Supay::Types::Branch]
      def update(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request_data = Supay::Branches::Types::UpdateBranchRequest.new(params).to_h
        non_body_param_names = %w[id]
        body = request_data.except(*non_body_param_names)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "PUT",
          path: "v1/branches/#{URI.encode_uri_component(params[:id].to_s)}",
          body: body,
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::Branch.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            404 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :id
      #
      # @example
      #   client.branches.delete(id: "id")
      #
      # @return [untyped]
      def delete(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "DELETE",
          path: "v1/branches/#{URI.encode_uri_component(params[:id].to_s)}",
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        return if code.between?(200, 299)

        error_class = Supay::Errors::ResponseError.subclass_for_code(code)
        error_types = {
          401 => Supay::Types::ErrorEnvelope,
          404 => Supay::Types::ErrorEnvelope,
          409 => Supay::Types::ErrorEnvelope
        }
        error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
        raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
      end
    end
  end
end
