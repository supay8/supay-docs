using NUnit.Framework;
using Supay;
using Supay.Test.Unit.MockServer;
using Supay.Test.Utils;

namespace Supay.Test.Unit.MockServer.Catalogs;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class GetReadinessTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string mockResponse = """
            {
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
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/companies/id/catalogs/readiness")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Catalogs.GetReadinessAsync(
            new GetReadinessCatalogsRequest { Id = "id" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string mockResponse = """
            {
              "ready": true,
              "missing": [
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
                }
              ]
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/companies/id/catalogs/readiness")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Catalogs.GetReadinessAsync(
            new GetReadinessCatalogsRequest { Id = "id" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
