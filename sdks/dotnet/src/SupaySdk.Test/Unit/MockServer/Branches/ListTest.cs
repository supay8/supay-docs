using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Branches;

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
                  "codigoSucursal": 1,
                  "name": "name",
                  "address": "address",
                  "active": true,
                  "createdAt": "2024-01-15T09:30:00.000Z"
                },
                {
                  "id": "id",
                  "companyId": "companyId",
                  "codigoSucursal": 1,
                  "name": "name",
                  "address": "address",
                  "active": true,
                  "createdAt": "2024-01-15T09:30:00.000Z"
                }
              ],
              "total": 1
            }
            """;

        Server
            .Given(WireMock.RequestBuilders.Request.Create().WithPath("/v1/branches").UsingGet())
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Branches.ListAsync(new ListBranchesRequest());
        JsonAssert.AreEqual(response, mockResponse);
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
                  "codigoSucursal": 1,
                  "name": "name",
                  "address": "address",
                  "active": true,
                  "createdAt": "2024-01-15T09:30:00.000Z"
                }
              ],
              "total": 1
            }
            """;

        Server
            .Given(WireMock.RequestBuilders.Request.Create().WithPath("/v1/branches").UsingGet())
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Branches.ListAsync(new ListBranchesRequest());
        JsonAssert.AreEqual(response, mockResponse);
    }
}
