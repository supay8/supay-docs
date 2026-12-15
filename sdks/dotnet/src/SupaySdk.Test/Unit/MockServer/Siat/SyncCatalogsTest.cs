using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Siat;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class SyncCatalogsTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string mockResponse = """
            {
              "requestId": "requestId",
              "success": true,
              "companyId": "companyId",
              "posId": "posId",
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
                    .WithPath("/v1/siat/sync/posId")
                    .UsingPost()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.SyncCatalogsAsync(
            new SyncCatalogsSiatRequest { PosId = "posId" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string mockResponse = """
            {
              "requestId": "requestId",
              "success": true,
              "companyId": "companyId",
              "posId": "posId",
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
                    .WithPath("/v1/siat/sync/posId")
                    .UsingPost()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.SyncCatalogsAsync(
            new SyncCatalogsSiatRequest { PosId = "posId" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
