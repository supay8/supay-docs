using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;

namespace SupaySdk.Test.Unit.MockServer.Catalogs;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class SearchProductsTest : BaseMockServerTest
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
                    .WithPath("/v1/companies/companyId/catalogs/productos-sin")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var items = await Client.Catalogs.SearchProductsAsync(
            new SearchProductsCatalogsRequest { CompanyId = "companyId" }
        );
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
                    .WithPath("/v1/companies/companyId/catalogs/productos-sin")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var items = await Client.Catalogs.SearchProductsAsync(
            new SearchProductsCatalogsRequest { CompanyId = "companyId" }
        );
        await foreach (var item in items)
        {
            Assert.That(item, Is.Not.Null);
            break; // Only check the first item
        }
    }
}
