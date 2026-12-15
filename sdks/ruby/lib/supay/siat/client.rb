# frozen_string_literal: true

module Supay
  module Siat
    class Client
      # @param client [Supay::Internal::Http::RawClient]
      #
      # @return [void]
      def initialize(client:)
        @client = client
      end

      # Deja el punto de venta listo para emitir en una sola llamada: solicita CUIS,
      # sincroniza catálogos y solicita CUFD. Puedes repetirlo sin riesgo: reutiliza lo vigente.
      #
      # Un HTTP 200 no garantiza que todo salió bien: revisa `readiness.ready` y `errors`.
      #
      # @param request_options [Hash]
      # @param params [Supay::Siat::Types::SetupRequest]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      #
      # @example
      #   client.siat.setup(pos_id: "posId")
      #
      # @return [Supay::Types::SetupResult]
      def setup(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/setup",
          body: Supay::Siat::Types::SetupRequest.new(params).to_h,
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::SetupResult.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope,
            500 => Supay::Types::ErrorEnvelope,
            503 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Fuerza la renovación del CUIS del punto de venta. Normalmente basta con `siat.setup`.
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :pos_id
      #
      # @example
      #   client.siat.request_cuis(pos_id: "posId")
      #
      # @return [Supay::Types::CuisResult]
      def request_cuis(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/siat/cuis/#{URI.encode_uri_component(params[:pos_id].to_s)}",
          request_options: request_options,
          max_retries: 0
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::CuisResult.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope,
            500 => Supay::Types::ErrorEnvelope,
            503 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Fuerza la renovación del CUFD (código diario). Requiere un CUIS vigente. Normalmente Supay lo renueva solo.
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :pos_id
      #
      # @example
      #   client.siat.request_cufd(pos_id: "posId")
      #
      # @return [Supay::Types::CufdResult]
      def request_cufd(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/siat/cufd/#{URI.encode_uri_component(params[:pos_id].to_s)}",
          request_options: request_options,
          max_retries: 0
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::CufdResult.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope,
            500 => Supay::Types::ErrorEnvelope,
            503 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Descarga del SIAT los catálogos de códigos del punto de venta. Revisa `operations` y `errors` en la respuesta.
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :pos_id
      # @option params [String, nil] :operation
      #
      # @example
      #   client.siat.sync_catalogs(pos_id: "posId")
      #
      # @return [Supay::Types::SyncSummary]
      def sync_catalogs(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        query_params = {}
        query_params["operation"] = params[:operation] if params.key?(:operation)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/siat/sync/#{URI.encode_uri_component(params[:pos_id].to_s)}",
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
          (response.body.to_s.empty? ? nil : Supay::Types::SyncSummary.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            401 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope,
            500 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Informa al SIAT un periodo sin conexión (evento significativo). Necesario antes de enviar facturas `OFFLINE` en
      # un paquete.
      #
      # @param request_options [Hash]
      # @param params [Supay::Siat::Types::SignificantEventRequest]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :pos_id
      #
      # @example
      #   client.siat.register_event(
      #     pos_id: "posId",
      #     codigo_motivo_evento: 1,
      #     descripcion: "descripcion",
      #     cufd_evento: "cufdEvento",
      #     fecha_hora_inicio_evento: "2024-01-15T09:30:00Z",
      #     fecha_hora_fin_evento: "2024-01-15T09:30:00Z"
      #   )
      #
      # @return [Supay::Types::SignificantEventResult]
      def register_event(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request_data = Supay::Siat::Types::SignificantEventRequest.new(params).to_h
        non_body_param_names = %w[posId]
        body = request_data.except(*non_body_param_names)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/siat/events/#{URI.encode_uri_component(params[:pos_id].to_s)}",
          body: body,
          request_options: request_options,
          max_retries: 0
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::SignificantEventResult.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope,
            422 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope,
            503 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Envía al SIAT las facturas que quedaron `OFFLINE`. No crea facturas nuevas.
      # Guarda el `batchId` de la respuesta y valídalo con `siat.validatePackage`.
      #
      # @param request_options [Hash]
      # @param params [Supay::Siat::Types::PackageRequest]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :pos_id
      #
      # @example
      #   client.siat.send_package(pos_id: "posId")
      #
      # @return [Supay::Types::PackageResult]
      def send_package(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request_data = Supay::Siat::Types::PackageRequest.new(params).to_h
        non_body_param_names = %w[posId]
        body = request_data.except(*non_body_param_names)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/siat/packages/#{URI.encode_uri_component(params[:pos_id].to_s)}",
          body: body,
          request_options: request_options,
          max_retries: 0
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::PackageResult.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope,
            422 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope,
            503 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Consulta al SIAT el resultado de un paquete. Después consulta cada factura por su `id`.
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :batch_id
      #
      # @example
      #   client.siat.validate_package(batch_id: "batchId")
      #
      # @return [Supay::Types::PackageResult]
      def validate_package(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/siat/packages/#{URI.encode_uri_component(params[:batch_id].to_s)}/validate",
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::PackageResult.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            404 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Envía un lote de facturas `PENDING`. Es la única vía para el sector 30.
      #
      # @param request_options [Hash]
      # @param params [Supay::Siat::Types::BulkRequest]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :pos_id
      #
      # @example
      #   client.siat.send_bulk(pos_id: "posId")
      #
      # @return [Supay::Types::PackageResult]
      def send_bulk(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request_data = Supay::Siat::Types::BulkRequest.new(params).to_h
        non_body_param_names = %w[posId]
        body = request_data.except(*non_body_param_names)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/siat/bulk/#{URI.encode_uri_component(params[:pos_id].to_s)}",
          body: body,
          request_options: request_options,
          max_retries: 0
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::PackageResult.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope,
            422 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope,
            503 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Consulta al SIAT el resultado de un lote masivo.
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :batch_id
      #
      # @example
      #   client.siat.validate_bulk(batch_id: "batchId")
      #
      # @return [Supay::Types::PackageResult]
      def validate_bulk(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/siat/bulk/#{URI.encode_uri_component(params[:batch_id].to_s)}/validate",
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::PackageResult.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            404 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Todos los catálogos sincronizados, agrupados por tipo.
      #
      # @param request_options [Hash]
      # @param _params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      #
      # @example
      #   client.siat.list_catalogs
      #
      # @return [Hash[String, Supay::Types::SiatCatalogResult]]
      def list_catalogs(request_options: {}, **_params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/siat/catalogs",
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::SiatCatalogsAll.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            401 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Un catálogo sincronizado, por su tipo.
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :tipo
      #
      # @example
      #   client.siat.get_catalog(tipo: "tipo")
      #
      # @return [Supay::Types::SiatCatalogResult]
      def get_catalog(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/siat/catalogs/#{URI.encode_uri_component(params[:tipo].to_s)}",
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::SiatCatalogResult.load(response.body))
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
