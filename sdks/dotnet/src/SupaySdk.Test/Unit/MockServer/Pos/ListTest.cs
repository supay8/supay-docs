using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Pos;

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
                {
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
                }
              ],
              "total": 1
            }
            """;

        Server
            .Given(WireMock.RequestBuilders.Request.Create().WithPath("/v1/pos").UsingGet())
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Pos.ListAsync(new ListPosRequest());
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
                  "branchId": "branchId",
                  "codigoSucursal": 1,
                  "codigoPuntoVenta": 1,
                  "name": "name",
                  "description": "description",
                  "tipoPuntoVenta": 1,
                  "cuis": "cuis",
                  "isActive": true,
                  "createdAt": "2024-01-15T09:30:00.000Z"
                }
              ],
              "total": 1
            }
            """;

        Server
            .Given(WireMock.RequestBuilders.Request.Create().WithPath("/v1/pos").UsingGet())
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Pos.ListAsync(new ListPosRequest());
        JsonAssert.AreEqual(response, mockResponse);
    }
}
