using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Invoices;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class EmitTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string requestJson = """
            {
              "posId": "posId",
              "customer": {
                "documentNumber": "documentNumber",
                "name": "name"
              }
            }
            """;

        const string mockResponse = """
            {
              "id": "id",
              "companyId": "companyId",
              "customerId": "customerId",
              "posId": "posId",
              "cufdId": "cufdId",
              "contingencyEventId": "contingencyEventId",
              "ajustaFacturaId": "ajustaFacturaId",
              "invoiceNumber": 1,
              "status": "PENDING",
              "cuf": "cuf",
              "subtotal": 1.1,
              "discount": 1.1,
              "total": 1.1,
              "codigoMetodoPago": 1,
              "codigoMoneda": 1,
              "tipoCambio": 1.1,
              "codigoDocumentoSector": 1,
              "codigoTipoFactura": 1,
              "layout": "layout",
              "modalidad": 1,
              "nombreEstudiante": "nombreEstudiante",
              "periodoFacturado": "periodoFacturado",
              "sectorData": {
                "sectorData": {
                  "key": "value"
                }
              },
              "emissionType": "EN_LINEA",
              "issueDate": "2024-01-15T09:30:00.000Z",
              "motivoAnulacion": 1,
              "fechaAnulacion": "2024-01-15T09:30:00.000Z",
              "siatReceptionCode": "siatReceptionCode",
              "siatMensajes": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                },
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ],
              "customer": {
                "id": "id",
                "name": "name",
                "documentType": "CI",
                "documentNumber": "documentNumber",
                "complement": "complement",
                "email": "email"
              },
              "items": [
                {
                  "id": "id",
                  "code": "code",
                  "description": "description",
                  "codigoActividad": "codigoActividad",
                  "codigoProductoSin": 1000000,
                  "unidadMedida": 1,
                  "quantity": 1.1,
                  "unitPrice": 1.1,
                  "discount": 1.1,
                  "subtotal": 1.1,
                  "sectorData": {
                    "sectorData": {
                      "key": "value"
                    }
                  }
                },
                {
                  "id": "id",
                  "code": "code",
                  "description": "description",
                  "codigoActividad": "codigoActividad",
                  "codigoProductoSin": 1000000,
                  "unidadMedida": 1,
                  "quantity": 1.1,
                  "unitPrice": 1.1,
                  "discount": 1.1,
                  "subtotal": 1.1,
                  "sectorData": {
                    "sectorData": {
                      "key": "value"
                    }
                  }
                }
              ],
              "createdAt": "2024-01-15T09:30:00.000Z",
              "company": {
                "id": "id",
                "nit": "nit",
                "businessName": "businessName",
                "ambiente": "PILOTO",
                "modalidad": 1,
                "municipio": "municipio",
                "direccion": "direccion",
                "telefono": "telefono",
                "codigoActividad": "codigoActividad",
                "piePagina": "piePagina",
                "usuarioSiat": "usuarioSiat",
                "certificateWebhookUrl": "certificateWebhookUrl",
                "invoiceEmailEnabled": true,
                "createdAt": "2024-01-15T09:30:00.000Z",
                "updatedAt": "2024-01-15T09:30:00.000Z"
              },
              "pos": {
                "id": "id",
                "companyId": "companyId",
                "branchId": "branchId",
                "codigoSucursal": 1,
                "codigoPuntoVenta": 1,
                "name": "name",
                "description": "description",
                "tipoPuntoVenta": 1,
                "cuis": "cuis",
                "isActive": true,
                "createdAt": "2024-01-15T09:30:00.000Z"
              },
              "cufdRecord": {
                "id": "id",
                "posId": "posId",
                "cufd": "cufd",
                "controlCode": "controlCode",
                "direccion": "direccion",
                "codigoQr": "codigoQr",
                "validFrom": "2024-01-15T09:30:00.000Z",
                "validTo": "2024-01-15T09:30:00.000Z",
                "active": true,
                "createdAt": "2024-01-15T09:30:00.000Z"
              },
              "xml": "xml",
              "xmlHash": "xmlHash",
              "archivo": "archivo",
              "hashArchivo": "hashArchivo"
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/invoices/emit")
                    .UsingPost()
                    .WithBodyAsJson(requestJson)
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Invoices.EmitAsync(
            new EmitInvoiceRequest
            {
                PosId = "posId",
                Customer = new CustomerInput
                {
                    DocumentType = null,
                    DocumentNumber = "documentNumber",
                    Complement = null,
                    Name = "name",
                    Email = null,
                },
                Items = null,
                InvoiceType = null,
                Sector = null,
                Data = null,
                Layout = null,
                ReferenceInvoiceId = null,
                Payment = null,
                Total = null,
            }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string requestJson = """
            {
              "posId": "5226da47-74da-4b27-a26d-892c62fa6d26",
              "sector": "1",
              "customer": {
                "documentType": "CI",
                "documentNumber": "1234567",
                "name": "Cliente de prueba"
              },
              "items": [
                {
                  "sku": "PRODUCTO-001",
                  "description": "Producto de prueba",
                  "codigoActividad": "101010",
                  "codigoProductoSin": 5113100,
                  "unidadMedida": 58,
                  "quantity": 1,
                  "price": 150
                }
              ]
            }
            """;

        const string mockResponse = """
            {
              "id": "0f8c2a6e-3b1d-4e7a-9c55-2d1f0a9b7e41",
              "companyId": "7a1e5c2b-9d40-4f3e-8b11-6c2d9e0f1a23",
              "customerId": "3c9d8e7f-1a2b-4c5d-8e9f-0a1b2c3d4e5f",
              "posId": "5226da47-74da-4b27-a26d-892c62fa6d26",
              "invoiceNumber": 1,
              "status": "ACCEPTED",
              "cuf": "46A1F0B1C3D2E5F60718293A4B5C6D7E8F9A0B1C2D3E4F5A6B7C8D9E",
              "subtotal": 150,
              "discount": 0,
              "total": 150,
              "codigoMetodoPago": 1,
              "codigoMoneda": 1,
              "tipoCambio": 1,
              "codigoDocumentoSector": 1,
              "codigoTipoFactura": 1,
              "modalidad": 1,
              "emissionType": "EN_LINEA",
              "issueDate": "2026-12-14T14:30:00.000Z",
              "customer": {
                "id": "3c9d8e7f-1a2b-4c5d-8e9f-0a1b2c3d4e5f",
                "name": "Cliente de prueba",
                "documentType": "CI",
                "documentNumber": "1234567"
              },
              "items": [
                {
                  "id": "9b8a7c6d-5e4f-4a3b-8c2d-1e0f9a8b7c6d",
                  "code": "PRODUCTO-001",
                  "description": "Producto de prueba",
                  "codigoActividad": "101010",
                  "codigoProductoSin": 5113100,
                  "unidadMedida": 58,
                  "quantity": 1,
                  "unitPrice": 150,
                  "discount": 0,
                  "subtotal": 150
                }
              ],
              "createdAt": "2026-12-14T14:30:00.000Z"
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/invoices/emit")
                    .UsingPost()
                    .WithBodyAsJson(requestJson)
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Invoices.EmitAsync(
            new EmitInvoiceRequest
            {
                PosId = "5226da47-74da-4b27-a26d-892c62fa6d26",
                Sector = "1",
                Customer = new CustomerInput
                {
                    DocumentType = DocumentType.Ci,
                    DocumentNumber = "1234567",
                    Name = "Cliente de prueba",
                },
                Items = new List<InvoiceItemInput>()
                {
                    new InvoiceItemInput
                    {
                        Sku = "PRODUCTO-001",
                        Description = "Producto de prueba",
                        CodigoActividad = "101010",
                        CodigoProductoSin = 5113100,
                        UnidadMedida = 58,
                        Quantity = 1,
                        Price = 150,
                    },
                },
            }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
