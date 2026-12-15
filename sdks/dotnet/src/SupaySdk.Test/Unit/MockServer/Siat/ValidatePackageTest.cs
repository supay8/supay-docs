using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Siat;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class ValidatePackageTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string mockResponse = """
            {
              "company": {
                "id": "id",
                "nit": "nit",
                "businessName": "businessName"
              },
              "pos": {
                "id": "id",
                "codigoSucursal": 1,
                "codigoPuntoVenta": 1,
                "description": "description"
              },
              "response": {
                "transaccion": true,
                "codigoEstado": 1,
                "codigoRecepcion": "codigoRecepcion",
                "mensajes": [
                  {
                    "codigo": 1,
                    "descripcion": "descripcion"
                  },
                  {
                    "codigo": 1,
                    "descripcion": "descripcion"
                  }
                ],
                "archivo": "archivo",
                "hashArchivo": "hashArchivo",
                "cantidadFacturas": 1,
                "cufs": [
                  "cufs",
                  "cufs"
                ]
              },
              "batches": [
                {
                  "batchId": "batchId",
                  "invoiceIds": [
                    "invoiceIds",
                    "invoiceIds"
                  ],
                  "status": "SENT",
                  "response": {
                    "transaccion": true,
                    "codigoEstado": 1,
                    "codigoRecepcion": "codigoRecepcion",
                    "mensajes": [
                      {
                        "codigo": 1,
                        "descripcion": "descripcion"
                      },
                      {
                        "codigo": 1,
                        "descripcion": "descripcion"
                      }
                    ],
                    "archivo": "archivo",
                    "hashArchivo": "hashArchivo",
                    "cantidadFacturas": 1,
                    "cufs": [
                      "cufs",
                      "cufs"
                    ]
                  },
                  "error": "error"
                },
                {
                  "batchId": "batchId",
                  "invoiceIds": [
                    "invoiceIds",
                    "invoiceIds"
                  ],
                  "status": "SENT",
                  "response": {
                    "transaccion": true,
                    "codigoEstado": 1,
                    "codigoRecepcion": "codigoRecepcion",
                    "mensajes": [
                      {
                        "codigo": 1,
                        "descripcion": "descripcion"
                      },
                      {
                        "codigo": 1,
                        "descripcion": "descripcion"
                      }
                    ],
                    "archivo": "archivo",
                    "hashArchivo": "hashArchivo",
                    "cantidadFacturas": 1,
                    "cufs": [
                      "cufs",
                      "cufs"
                    ]
                  },
                  "error": "error"
                }
              ]
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/siat/packages/batchId/validate")
                    .UsingPost()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.ValidatePackageAsync(
            new ValidatePackageSiatRequest { BatchId = "batchId" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string mockResponse = """
            {
              "company": {
                "id": "id",
                "nit": "nit",
                "businessName": "businessName"
              },
              "pos": {
                "id": "id",
                "codigoSucursal": 1,
                "codigoPuntoVenta": 1,
                "description": "description"
              },
              "response": {
                "transaccion": true,
                "codigoEstado": 1,
                "codigoRecepcion": "codigoRecepcion",
                "mensajes": [
                  {}
                ],
                "archivo": "archivo",
                "hashArchivo": "hashArchivo",
                "cantidadFacturas": 1,
                "cufs": [
                  "cufs"
                ]
              },
              "batches": [
                {
                  "batchId": "batchId",
                  "invoiceIds": [
                    "invoiceIds"
                  ],
                  "status": "SENT",
                  "error": "error"
                }
              ]
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/siat/packages/batchId/validate")
                    .UsingPost()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.ValidatePackageAsync(
            new ValidatePackageSiatRequest { BatchId = "batchId" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
