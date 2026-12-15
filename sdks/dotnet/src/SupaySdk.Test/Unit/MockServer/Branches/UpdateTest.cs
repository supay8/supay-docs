using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Branches;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class UpdateTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string requestJson = """
            {}
            """;

        const string mockResponse = """
            {
              "id": "id",
              "companyId": "companyId",
              "codigoSucursal": 1,
              "name": "name",
              "address": "address",
              "active": true,
              "createdAt": "2024-01-15T09:30:00.000Z"
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/branches/id")
                    .WithHeader("Content-Type", "application/json")
                    .UsingPut()
                    .WithBodyAsJson(requestJson)
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Branches.UpdateAsync(
            new UpdateBranchRequest
            {
                Id = "id",
                CodigoSucursal = null,
                Name = null,
                Address = null,
                Active = null,
            }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string requestJson = """
            {}
            """;

        const string mockResponse = """
            {
              "id": "id",
              "companyId": "companyId",
              "codigoSucursal": 1,
              "name": "name",
              "address": "address",
              "active": true,
              "createdAt": "2024-01-15T09:30:00.000Z"
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/branches/id")
                    .WithHeader("Content-Type", "application/json")
                    .UsingPut()
                    .WithBodyAsJson(requestJson)
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Branches.UpdateAsync(new UpdateBranchRequest { Id = "id" });
        JsonAssert.AreEqual(response, mockResponse);
    }
}
