using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Catalogs;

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
                    .WithPath("/v1/companies/companyId/catalogs/readiness")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Catalogs.GetReadinessAsync(
            new GetReadinessCatalogsRequest { CompanyId = "companyId" }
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
                    .WithPath("/v1/companies/companyId/catalogs/readiness")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Catalogs.GetReadinessAsync(
            new GetReadinessCatalogsRequest { CompanyId = "companyId" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
