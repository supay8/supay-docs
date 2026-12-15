# frozen_string_literal: true

module Supay
  module Invoices
    class Client
      # @param client [Supay::Internal::Http::RawClient]
      #
      # @return [void]
      def initialize(client:)
        @client = client
      end

      # Devuelve una página de facturas de tu empresa, de la más reciente a la más antigua.
      # Úsalo para encontrar una factura cuando no tienes su `id` (por ejemplo, tras un corte
      # de conexión) antes de volver a emitir.
      #
      # Returns a `Supay::Internal::OffsetItemIterator` that yields each `Supay::Types::Invoice` in the `items` field of
      # every page, requesting pages as they are needed. Call `pages` on it to get each page as a
      # `Supay::Types::InvoiceList`, including its other fields.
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
      # @option params [String, nil] :pos_id
      # @option params [String, nil] :status
      # @option params [String, nil] :q
      # @option params [String, nil] :from
      # @option params [String, nil] :to
      # @option params [Integer, nil] :limit
      # @option params [Integer, nil] :offset
      #
      # @example
      #   client.invoices.list
      #
      # @return [Supay::Internal::OffsetItemIterator]
      def list(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        query_params = {}
        query_params["posId"] = params[:pos_id] if params.key?(:pos_id)
        query_params["status"] = params[:status] if params.key?(:status)
        query_params["q"] = params[:q] if params.key?(:q)
        query_params["from"] = params[:from] if params.key?(:from)
        query_params["to"] = params[:to] if params.key?(:to)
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
            path: "v1/invoices",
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
            parsed_response = (response.body.to_s.empty? ? nil : Supay::Types::InvoiceList.load(response.body))
            [parsed_response, response]
          else
            error_class = Supay::Errors::ResponseError.subclass_for_code(code)
            error_types = {
              401 => Supay::Types::ErrorEnvelope,
              429 => Supay::Types::ErrorEnvelope
            }
            error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
            raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
          end
        end
      end

      # Guarda la factura en estado `PENDING` sin enviarla al SIAT. Emítela después
      # con `invoices.emitDraft`. Para el caso normal usa `invoices.emit`, que hace
      # ambas cosas en una llamada.
      #
      # @param request_options [Hash]
      # @param params [Supay::Types::EmitInvoiceRequest]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      #
      # @example
      #   client.invoices.create(
      #     pos_id: "posId",
      #     customer: {
      #       documentNumber: "documentNumber",
      #       name: "name"
      #     }
      #   )
      #
      # @return [Supay::Types::Invoice]
      def create(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/invoices",
          body: Supay::Types::EmitInvoiceRequest.new(params).to_h,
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
          (response.body.to_s.empty? ? nil : Supay::Types::Invoice.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope,
            500 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Valida, crea y envía la factura al SIAT en una sola llamada.
      #
      # Lee `status` en la respuesta:
      # - `ACCEPTED`: aceptada. Guarda `id` y `cuf`.
      # - `OBSERVED`: recibida con observaciones (ver `siatMensajes`).
      # - `OFFLINE`: el SIAT no respondió; la factura quedó firmada en contingencia
      #   y se enviará en un paquete (`contingencyEventId`).
      #
      # **Cada llamada crea una factura nueva** y nunca se reintenta automáticamente.
      # Si no recibes respuesta, busca la factura con `invoices.list` antes de repetir.
      # Si un error trae `error.invoiceId`, la factura ya existe.
      #
      # El sector 30 no se emite aquí: usa `siat.sendBulk`.
      #
      # @param request_options [Hash]
      # @param params [Supay::Types::EmitInvoiceRequest]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      #
      # @example
      #   client.invoices.emit(
      #     pos_id: "5226da47-74da-4b27-a26d-892c62fa6d26",
      #     customer: {
      #       documentType: "CI",
      #       documentNumber: "1234567",
      #       name: "Cliente de prueba"
      #     },
      #     items: [{
      #       sku: "PRODUCTO-001",
      #       description: "Producto de prueba",
      #       codigoActividad: "101010",
      #       codigoProductoSin: 5113100,
      #       unidadMedida: 58,
      #       quantity: 1,
      #       price: 150
      #     }],
      #     sector: "1"
      #   )
      #
      # @return [Supay::Types::Invoice]
      def emit(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/invoices/emit",
          body: Supay::Types::EmitInvoiceRequest.new(params).to_h,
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
          (response.body.to_s.empty? ? nil : Supay::Types::Invoice.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope,
            422 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope,
            500 => Supay::Types::ErrorEnvelope,
            503 => Supay::Types::ErrorEnvelope,
            504 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Perfiles de todos los sectores: qué campos acepta `data` (`camposDatosSector`) y
      # `items[].data` (`camposDatosSectorDetalle`), cuáles son obligatorios y si están
      # habilitados para tu empresa (`habilitado`).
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
      #   client.invoices.list_sectors
      #
      # @return [Array[Supay::Types::SectorProfile]]
      def list_sectors(request_options: {}, **_params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/invoices/sectors",
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        if code.between?(200, 299)
          (response.body.to_s.empty? ? nil : Supay::Types::SectorList.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            401 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Emite una factura `PENDING` creada con `invoices.create`. No crea una factura nueva.
      #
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
      #   client.invoices.emit_draft(id: "id")
      #
      # @return [Supay::Types::Invoice]
      def emit_draft(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/invoices/#{URI.encode_uri_component(params[:id].to_s)}/emit",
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
          (response.body.to_s.empty? ? nil : Supay::Types::Invoice.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            404 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope,
            422 => Supay::Types::ErrorEnvelope,
            429 => Supay::Types::ErrorEnvelope,
            500 => Supay::Types::ErrorEnvelope,
            503 => Supay::Types::ErrorEnvelope,
            504 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Devuelve la factura guardada en Supay. Úsalo para conocer su `status` sin crear otra.
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :id
      # @option params [String, nil] :include
      #
      # @example
      #   client.invoices.get(id: "id")
      #
      # @return [Supay::Types::Invoice]
      def get(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        query_params = {}
        query_params["include"] = params[:include] if params.key?(:include)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/invoices/#{URI.encode_uri_component(params[:id].to_s)}",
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
          (response.body.to_s.empty? ? nil : Supay::Types::Invoice.load(response.body))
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

      # Pregunta al SIAT por la factura y actualiza su `status`. Útil cuando el resultado de la emisión no fue claro.
      #
      # @param request_options [Hash]
      # @param params [Hash]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :id
      # @option params [String, nil] :include
      #
      # @example
      #   client.invoices.get_siat_status(id: "id")
      #
      # @return [Supay::Types::Invoice]
      def get_siat_status(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        query_params = {}
        query_params["include"] = params[:include] if params.key?(:include)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/invoices/#{URI.encode_uri_component(params[:id].to_s)}/siat-status",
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
          (response.body.to_s.empty? ? nil : Supay::Types::Invoice.load(response.body))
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

      # Anula una factura emitida. `codigoMotivo` sale del catálogo `motivosAnulacion`
      # (`catalogs.getEmissionBootstrap`).
      #
      # @param request_options [Hash]
      # @param params [Supay::Invoices::Types::AnnulRequest]
      # @option request_options [String] :base_url
      # @option request_options [Hash{String => Object}] :additional_headers
      # @option request_options [Hash{String => Object}] :additional_query_parameters
      # @option request_options [Hash{String => Object}] :additional_body_parameters
      # @option request_options [Integer] :timeout_in_seconds
      # @option params [String] :id
      #
      # @example
      #   client.invoices.annul(id: "id")
      #
      # @return [Supay::Types::Invoice]
      def annul(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request_data = Supay::Invoices::Types::AnnulRequest.new(params).to_h
        non_body_param_names = %w[id]
        body = request_data.except(*non_body_param_names)

        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/invoices/#{URI.encode_uri_component(params[:id].to_s)}/annul",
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
          (response.body.to_s.empty? ? nil : Supay::Types::Invoice.load(response.body))
        else
          error_class = Supay::Errors::ResponseError.subclass_for_code(code)
          error_types = {
            400 => Supay::Types::ErrorEnvelope,
            401 => Supay::Types::ErrorEnvelope,
            404 => Supay::Types::ErrorEnvelope,
            409 => Supay::Types::ErrorEnvelope,
            422 => Supay::Types::ErrorEnvelope
          }
          error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
          raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
        end
      end

      # Deja sin efecto la anulación de una factura `CANCELLED`.
      #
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
      #   client.invoices.revert_annul(id: "id")
      #
      # @return [Supay::Types::Invoice]
      def revert_annul(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "POST",
          path: "v1/invoices/#{URI.encode_uri_component(params[:id].to_s)}/annul/revert",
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
          (response.body.to_s.empty? ? nil : Supay::Types::Invoice.load(response.body))
        else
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

      # XML firmado de la factura. Si aún no existe responde 409; consulta la factura y vuelve a intentar. No vuelvas a
      # emitir.
      #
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
      #   client.invoices.download_xml(id: "id")
      #
      # @return [String]
      def download_xml(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/invoices/#{URI.encode_uri_component(params[:id].to_s)}/xml",
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        return response.body if code.between?(200, 299)

        error_class = Supay::Errors::ResponseError.subclass_for_code(code)
        error_types = {
          401 => Supay::Types::ErrorEnvelope,
          404 => Supay::Types::ErrorEnvelope,
          409 => Supay::Types::ErrorEnvelope
        }
        error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
        raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
      end

      # Representación imprimible de la factura, lista para enviar al cliente.
      #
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
      #   client.invoices.download_pdf(id: "id")
      #
      # @return [String]
      def download_pdf(request_options: {}, **params)
        params = Supay::Internal::Types::Utils.normalize_keys(params)
        request = Supay::Internal::JSON::Request.new(
          base_url: request_options[:base_url],
          method: "GET",
          path: "v1/invoices/#{URI.encode_uri_component(params[:id].to_s)}/pdf",
          request_options: request_options
        )
        begin
          response = @client.send(request)
        rescue Net::HTTPRequestTimeout
          raise Supay::Errors::TimeoutError
        end
        code = response.code.to_i
        return response.body if code.between?(200, 299)

        error_class = Supay::Errors::ResponseError.subclass_for_code(code)
        error_types = {
          401 => Supay::Types::ErrorEnvelope,
          404 => Supay::Types::ErrorEnvelope
        }
        error_body = Supay::Errors::ResponseError.load_error_body(code, response.body, error_types)
        raise error_class.new(response.body, code: code, body: error_body, headers: response.to_hash)
      end
    end
  end
end
