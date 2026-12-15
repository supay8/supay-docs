# frozen_string_literal: true

require_relative "../../supay"

module Supay
  module Types
    class Company < Internal::Types::Model
      field :id, -> { String }, optional: true, nullable: false

      field :nit, -> { String }, optional: true, nullable: false

      field :business_name, -> { String }, optional: true, nullable: false, api_name: "businessName"

      field :ambiente, -> { Supay::Types::CompanyAmbiente }, optional: true, nullable: false

      field :modalidad, -> { Integer }, optional: true, nullable: false

      field :municipio, -> { String }, optional: true, nullable: false

      field :direccion, -> { String }, optional: true, nullable: false

      field :telefono, -> { String }, optional: true, nullable: false

      field :codigo_actividad, -> { String }, optional: true, nullable: false, api_name: "codigoActividad"

      field :pie_pagina, -> { String }, optional: true, nullable: false, api_name: "piePagina"

      field :usuario_siat, -> { String }, optional: true, nullable: false, api_name: "usuarioSiat"

      field :certificate_webhook_url, -> { String }, optional: true, nullable: false, api_name: "certificateWebhookUrl"

      field :invoice_email_enabled, -> { Internal::Types::Boolean }, optional: true, nullable: false, api_name: "invoiceEmailEnabled"

      field :created_at, -> { String }, optional: true, nullable: false, api_name: "createdAt"

      field :updated_at, -> { String }, optional: true, nullable: false, api_name: "updatedAt"
    end
  end
end
