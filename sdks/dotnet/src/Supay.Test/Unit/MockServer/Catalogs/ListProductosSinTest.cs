using NUnit.Framework;
using Supay;
using Supay.Test.Unit.MockServer;
using Supay.Test.Utils;

namespace Supay.Test.Unit.MockServer.Catalogs;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class ListProductosSinTest : BaseMockServerTest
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
                  "codigoProductoSin": 1000000,
                  "codigoActividad": "codigoActividad",
                  "descripcion": "descripcion",
                  "active": true,
                  "syncedAt": "2024-01-15T09:30:00.000Z",
                  "createdAt": "2024-01-15T09:30:00.000Z",
                  "updatedAt": "2024-01-15T09:30:00.000Z"
                },
                {
                  "id": "id",
                  "companyId": "companyId",
                  "codigoProductoSin": 1000000,
                  "codigoActividad": "codigoActividad",
                  "descripcion": "descripcion",
                  "active": true,
                  "syncedAt": "2024-01-15T09:30:00.000Z",
                  "createdAt": "2024-01-15T09:30:00.000Z",
                  "updatedAt": "2024-01-15T09:30:00.000Z"
                }
              ],
              "limit": 1,
              "offset": 1,
              "total": 1000000
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/companies/id/catalogs/productos-sin")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Catalogs.ListProductosSinAsync(
            new ListProductosSinCatalogsRequest { Id = "id" }
        );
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
                  "codigoProductoSin": 1000000,
                  "codigoActividad": "codigoActividad",
                  "descripcion": "descripcion",
                  "active": true,
                  "syncedAt": "2024-01-15T09:30:00.000Z",
                  "createdAt": "2024-01-15T09:30:00.000Z",
                  "updatedAt": "2024-01-15T09:30:00.000Z"
                }
              ],
              "limit": 1,
              "offset": 1,
              "total": 1000000
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/companies/id/catalogs/productos-sin")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Catalogs.ListProductosSinAsync(
            new ListProductosSinCatalogsRequest { Id = "id" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
