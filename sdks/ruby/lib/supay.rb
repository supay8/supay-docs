# frozen_string_literal: true

require "json"
require "net/http"
require "securerandom"
require "time"

require_relative "supay/version"
require_relative "supay/internal/json/serializable"
require_relative "supay/internal/types/type"
require_relative "supay/internal/types/utils"
require_relative "supay/internal/types/union"
require_relative "supay/internal/errors/constraint_error"
require_relative "supay/internal/errors/type_error"
require_relative "supay/internal/http/base_request"
require_relative "supay/internal/json/request"
require_relative "supay/internal/http/raw_client"
require_relative "supay/internal/multipart/multipart_encoder"
require_relative "supay/internal/multipart/multipart_form_data_part"
require_relative "supay/internal/multipart/multipart_form_data"
require_relative "supay/internal/multipart/multipart_request"
require_relative "supay/internal/types/model/field"
require_relative "supay/internal/types/model"
require_relative "supay/internal/types/array"
require_relative "supay/internal/types/boolean"
require_relative "supay/internal/types/enum"
require_relative "supay/internal/types/hash"
require_relative "supay/internal/types/unknown"
require_relative "supay/errors/api_error"
require_relative "supay/errors/response_error"
require_relative "supay/errors/client_error"
require_relative "supay/errors/redirect_error"
require_relative "supay/errors/server_error"
require_relative "supay/errors/timeout_error"
require_relative "supay/internal/iterators/item_iterator"
require_relative "supay/internal/iterators/cursor_item_iterator"
require_relative "supay/internal/iterators/offset_item_iterator"
require_relative "supay/internal/iterators/cursor_page_iterator"
require_relative "supay/internal/iterators/offset_page_iterator"
require_relative "supay/errors/connection_error"
require_relative "supay/client"
require_relative "supay/system/client"
require_relative "supay/branches/client"
require_relative "supay/branches/types/list_branches_request"
require_relative "supay/branches/types/create_branch_request"
require_relative "supay/branches/types/get_branches_request"
require_relative "supay/branches/types/update_branch_request"
require_relative "supay/branches/types/delete_branches_request"
require_relative "supay/pos/client"
require_relative "supay/pos/types/list_pos_request"
require_relative "supay/pos/types/create_pos_request"
require_relative "supay/pos/types/get_pos_request"
require_relative "supay/pos/types/delete_pos_request"
require_relative "supay/pos/types/update_pos_request"
require_relative "supay/siat/client"
require_relative "supay/siat/types/setup_request"
require_relative "supay/siat/types/request_cuis_siat_request"
require_relative "supay/siat/types/request_cufd_siat_request"
require_relative "supay/siat/types/sync_catalogs_siat_request"
require_relative "supay/siat/types/significant_event_request"
require_relative "supay/siat/types/package_request"
require_relative "supay/siat/types/validate_package_siat_request"
require_relative "supay/siat/types/bulk_request"
require_relative "supay/siat/types/validate_bulk_siat_request"
require_relative "supay/siat/types/get_catalog_siat_request"
require_relative "supay/catalogs/client"
require_relative "supay/catalogs/types/get_readiness_catalogs_request"
require_relative "supay/catalogs/types/search_products_catalogs_request"
require_relative "supay/catalogs/types/get_emission_bootstrap_catalogs_request"
require_relative "supay/invoices/client"
require_relative "supay/invoices/types/list_invoices_request"
require_relative "supay/invoices/types/emit_draft_invoices_request"
require_relative "supay/invoices/types/get_invoices_request"
require_relative "supay/invoices/types/get_siat_status_invoices_request"
require_relative "supay/invoices/types/annul_request"
require_relative "supay/invoices/types/revert_annul_invoices_request"
require_relative "supay/invoices/types/download_xml_invoices_request"
require_relative "supay/invoices/types/download_pdf_invoices_request"
require_relative "supay/environment"

module Supay
  module Types
    autoload :HealthStatus, ::File.join(__dir__, "supay/types/health_status")
    autoload :Branch, ::File.join(__dir__, "supay/types/branch")
    autoload :BranchList, ::File.join(__dir__, "supay/types/branch_list")
    autoload :PointOfSale, ::File.join(__dir__, "supay/types/point_of_sale")
    autoload :PointOfSaleList, ::File.join(__dir__, "supay/types/point_of_sale_list")
    autoload :FiscalMessage, ::File.join(__dir__, "supay/types/fiscal_message")
    autoload :CuisResponse, ::File.join(__dir__, "supay/types/cuis_response")
    autoload :CufdRecord, ::File.join(__dir__, "supay/types/cufd_record")
    autoload :SyncOperationResultStatus, ::File.join(__dir__, "supay/types/sync_operation_result_status")
    autoload :SyncOperationResult, ::File.join(__dir__, "supay/types/sync_operation_result")
    autoload :SyncOperationError, ::File.join(__dir__, "supay/types/sync_operation_error")
    autoload :CatalogSyncStateStatus, ::File.join(__dir__, "supay/types/catalog_sync_state_status")
    autoload :CatalogSyncState, ::File.join(__dir__, "supay/types/catalog_sync_state")
    autoload :CatalogReadiness, ::File.join(__dir__, "supay/types/catalog_readiness")
    autoload :SetupResult, ::File.join(__dir__, "supay/types/setup_result")
    autoload :CuisResult, ::File.join(__dir__, "supay/types/cuis_result")
    autoload :CufdResult, ::File.join(__dir__, "supay/types/cufd_result")
    autoload :SyncSummary, ::File.join(__dir__, "supay/types/sync_summary")
    autoload :CompanyAmbiente, ::File.join(__dir__, "supay/types/company_ambiente")
    autoload :Company, ::File.join(__dir__, "supay/types/company")
    autoload :FiscalEventResult, ::File.join(__dir__, "supay/types/fiscal_event_result")
    autoload :BatchCompany, ::File.join(__dir__, "supay/types/batch_company")
    autoload :BatchPointOfSale, ::File.join(__dir__, "supay/types/batch_point_of_sale")
    autoload :SignificantEventResult, ::File.join(__dir__, "supay/types/significant_event_result")
    autoload :BatchResultStatus, ::File.join(__dir__, "supay/types/batch_result_status")
    autoload :FiscalPackageResult, ::File.join(__dir__, "supay/types/fiscal_package_result")
    autoload :BatchResult, ::File.join(__dir__, "supay/types/batch_result")
    autoload :PackageResult, ::File.join(__dir__, "supay/types/package_result")
    autoload :SiatCatalogResult, ::File.join(__dir__, "supay/types/siat_catalog_result")
    autoload :SiatCatalogsAll, ::File.join(__dir__, "supay/types/siat_catalogs_all")
    autoload :SinProduct, ::File.join(__dir__, "supay/types/sin_product")
    autoload :ProductosSinResult, ::File.join(__dir__, "supay/types/productos_sin_result")
    autoload :CatalogCodigoDesc, ::File.join(__dir__, "supay/types/catalog_codigo_desc")
    autoload :SiatActividad, ::File.join(__dir__, "supay/types/siat_actividad")
    autoload :DocumentoSectorItem, ::File.join(__dir__, "supay/types/documento_sector_item")
    autoload :SiatLeyenda, ::File.join(__dir__, "supay/types/siat_leyenda")
    autoload :EmisionBootstrapResult, ::File.join(__dir__, "supay/types/emision_bootstrap_result")
    autoload :DocumentType, ::File.join(__dir__, "supay/types/document_type")
    autoload :CustomerInput, ::File.join(__dir__, "supay/types/customer_input")
    autoload :InvoiceItemInput, ::File.join(__dir__, "supay/types/invoice_item_input")
    autoload :PaymentInput, ::File.join(__dir__, "supay/types/payment_input")
    autoload :InvoiceType, ::File.join(__dir__, "supay/types/invoice_type")
    autoload :EmitInvoiceRequest, ::File.join(__dir__, "supay/types/emit_invoice_request")
    autoload :InvoiceStatus, ::File.join(__dir__, "supay/types/invoice_status")
    autoload :EmissionType, ::File.join(__dir__, "supay/types/emission_type")
    autoload :InvoiceCustomer, ::File.join(__dir__, "supay/types/invoice_customer")
    autoload :InvoiceItem, ::File.join(__dir__, "supay/types/invoice_item")
    autoload :SiatMensaje, ::File.join(__dir__, "supay/types/siat_mensaje")
    autoload :Invoice, ::File.join(__dir__, "supay/types/invoice")
    autoload :InvoiceList, ::File.join(__dir__, "supay/types/invoice_list")
    autoload :SectorField, ::File.join(__dir__, "supay/types/sector_field")
    autoload :SectorProfile, ::File.join(__dir__, "supay/types/sector_profile")
    autoload :SectorList, ::File.join(__dir__, "supay/types/sector_list")
    autoload :ErrorBodyCode, ::File.join(__dir__, "supay/types/error_body_code")
    autoload :ErrorDetail, ::File.join(__dir__, "supay/types/error_detail")
    autoload :ErrorBody, ::File.join(__dir__, "supay/types/error_body")
    autoload :ErrorEnvelope, ::File.join(__dir__, "supay/types/error_envelope")
  end
end

module Supay
  # Atajo: `Supay.new(api_key: "...")` equivale a `Supay::Client.new(api_key: "...")`.
  def self.new(**kwargs)
    Client.new(**kwargs)
  end
end
