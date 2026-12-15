using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;
using SupaySdk.Test.Utils;

namespace SupaySdk.Test.Unit.MockServer.Siat;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class RequestCuisTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public async Task MockServerTest_1()
    {
        const string mockResponse = """
            {
              "success": true,
              "cuis": "cuis",
              "fechaVigencia": "2024-01-15T09:30:00.000Z",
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
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/siat/cuis/posId")
                    .UsingPost()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.RequestCuisAsync(
            new RequestCuisSiatRequest { PosId = "posId" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }

    [NUnit.Framework.Test]
    public async Task MockServerTest_2()
    {
        const string mockResponse = """
            {
              "success": true,
              "cuis": "cuis",
              "fechaVigencia": "2024-01-15T09:30:00.000Z",
              "mensajes": [
                {
                  "codigo": 1,
                  "descripcion": "descripcion"
                }
              ]
            }
            """;

        Server
            .Given(
                WireMock
                    .RequestBuilders.Request.Create()
                    .WithPath("/v1/siat/cuis/posId")
                    .UsingPost()
            )
            .RespondWith(
                WireMock
                    .ResponseBuilders.Response.Create()
                    .WithStatusCode(200)
                    .WithBody(mockResponse)
            );

        var response = await Client.Siat.RequestCuisAsync(
            new RequestCuisSiatRequest { PosId = "posId" }
        );
        JsonAssert.AreEqual(response, mockResponse);
    }
}
