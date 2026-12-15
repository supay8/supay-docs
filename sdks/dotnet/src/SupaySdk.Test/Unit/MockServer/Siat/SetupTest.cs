using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Siat;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class SetupTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string requestJson = """
            {
              "posId": "posId"
            }
            """;

        const string mockResponse = """
            {
              "requestId": "requestId",
              "cuis": {
                "codigo": "codigo",
                "fechaVigencia": "2024-01-15T09:30:00.000Z",
                "transaccion": true,
                "mensajes": [
                  {
                    "codigo": 1,
                    "descripcion": "descripcion"
                  },
                  {
                    "codigo": 1,
                    "descripcion": "descripcion"
                  }
                ]
              },
              "cufd": {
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
              "operations": [
                {
                  "operation": "operation",
                  "transaccion": true,
                  "codigos": 1,
                  "status": "SUCCESS",
                  "rowsSaved": 1,
                  "fechaHora": "2024-01-15T09:30:00.000Z"
                },
                {
                  "operation": "operation",
                  "transaccion": true,
                  "codigos": 1,
                  "status": "SUCCESS",
                  "rowsSaved": 1,
                  "fechaHora": "2024-01-15T09:30:00.000Z"
                }
              ],
              "errors": [
                {
                  "problem": {
                    "key": "value"
                  },
                  "operation": "operation",
                  "error": "error"
                },
                {
                  "problem": {
                    "key": "value"
                  },
                  "operation": "operation",
                  "error": "error"
                }
              ],
              "readiness": {
                "ready": true,
                "missing": [
                  "missing",
                  "missing"
                ],
                "states": [
                  {
                    "companyId": "companyId",
                    "posId": "posId",
                    "operation": "operation",
                    "status": "SUCCESS",
                    "rowsSaved": 1,
                    "syncedAt": "2024-01-15T09:30:00.000Z",
                    "error": "error"
                  },
                  {
                    "companyId": "companyId",
                    "posId": "posId",
                    "operation": "operation",
                    "status": "SUCCESS",
                    "rowsSaved": 1,
                    "syncedAt": "2024-01-15T09:30:00.000Z",
                    "error": "error"
                  }
                ]
              }
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/setup")
                    .WithHeader("Content-Type", "application/json")
                    .UsingPost()
                    .WithBodyAsJson(requestJson)
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.SetupAsync(new SetupRequest { PosId = "posId" });
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string requestJson = """
            {
              "posId": "posId"
            }
            """;

        const string mockResponse = """
            {
              "requestId": "requestId",
              "cuis": {
                "codigo": "codigo",
                "fechaVigencia": "2024-01-15T09:30:00.000Z",
                "transaccion": true,
                "mensajes": [
                  {}
                ]
              },
              "cufd": {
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
              "operations": [
                {
                  "operation": "operation",
                  "transaccion": true,
                  "codigos": 1,
                  "status": "SUCCESS",
                  "rowsSaved": 1,
                  "fechaHora": "2024-01-15T09:30:00.000Z"
                }
              ],
              "errors": [
                {
                  "problem": {
                    "key": "value"
                  },
                  "operation": "operation",
                  "error": "error"
                }
              ],
              "readiness": {
                "ready": true,
                "missing": [
                  "missing"
                ],
                "states": [
                  {}
                ]
              }
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/setup")
                    .WithHeader("Content-Type", "application/json")
                    .UsingPost()
                    .WithBodyAsJson(requestJson)
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.SetupAsync(new SetupRequest { PosId = "posId" });
        JsonAssert.AreEqual(response, mockResponse);
    }
}
