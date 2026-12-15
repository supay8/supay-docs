using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;

namespace SupaySdk.Test.Unit.MockServer.Invoices;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class ListTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string mockResponse = """
            {
              "items": [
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
                },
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
              ],
              "total": 1,
              "limit": 1,
              "offset": 1
            }
            """;

        Server
            .Given(WireMock.RequestBuilders.Request.Create().WithPath("/v1/invoices").UsingGet())
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var items = await Client.Invoices.ListAsync(new ListInvoicesRequest());
        await foreach (var item in items)
        {
            Assert.That(item, Is.Not.Null);
            break; // Only check the first item
        }
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string mockResponse = """
            {
              "items": [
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
                    "key": "value"
                  },
                  "emissionType": "EN_LINEA",
                  "issueDate": "2024-01-15T09:30:00.000Z",
                  "motivoAnulacion": 1,
                  "fechaAnulacion": "2024-01-15T09:30:00.000Z",
                  "siatReceptionCode": "siatReceptionCode",
                  "siatMensajes": [
                    {}
                  ],
                  "customer": {
                    "id": "id",
                    "name": "name",
                    "documentType": "CI",
                    "documentNumber": "documentNumber"
                  },
                  "items": [
                    {
                      "id": "id",
                      "code": "code",
                      "description": "description",
                      "quantity": 1.1,
                      "unitPrice": 1.1,
                      "discount": 1.1,
                      "subtotal": 1.1
                    }
                  ],
                  "createdAt": "2024-01-15T09:30:00.000Z",
                  "xml": "xml",
                  "xmlHash": "xmlHash",
                  "archivo": "archivo",
                  "hashArchivo": "hashArchivo"
                }
              ],
              "total": 1,
              "limit": 1,
              "offset": 1
            }
            """;

        Server
            .Given(WireMock.RequestBuilders.Request.Create().WithPath("/v1/invoices").UsingGet())
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var items = await Client.Invoices.ListAsync(new ListInvoicesRequest());
        await foreach (var item in items)
        {
            Assert.That(item, Is.Not.Null);
            break; // Only check the first item
        }
    }
}
