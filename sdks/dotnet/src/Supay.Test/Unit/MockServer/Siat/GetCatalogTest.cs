using NUnit.Framework;
using Supay;
using Supay.Test.Unit.MockServer;
using Supay.Test.Utils;

namespace Supay.Test.Unit.MockServer.Siat;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class GetCatalogTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string mockResponse = """
            {
              "tipo": "tipo",
              "cantidad": 1,
              "items": [
                {
                  "key": "value"
                },
                {
                  "key": "value"
                }
              ]
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/siat/catalogs/tipo")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.GetCatalogAsync(
            new GetCatalogSiatRequest { Tipo = "tipo" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string mockResponse = """
            {
              "tipo": "tipo",
              "cantidad": 1,
              "items": [
                {
                  "key": "value"
                }
              ]
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/siat/catalogs/tipo")
                    .UsingGet()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.GetCatalogAsync(
            new GetCatalogSiatRequest { Tipo = "tipo" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
