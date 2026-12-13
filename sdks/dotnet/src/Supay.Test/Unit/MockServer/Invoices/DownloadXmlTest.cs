using NUnit.Framework;
using Supay;
using Supay.Test.Unit.MockServer;

namespace Supay.Test.Unit.MockServer.Invoices;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class DownloadXmlTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public void MockServerTest_1()
    {
        Server
            .Given(
                WireMock.RequestBuilders.Request.Create().WithPath("/v1/invoices/id/xml").UsingGet()
            )
            .RespondWith(WireMock.ResponseBuilders.Response.Create().WithStatusCode(200));

        Assert.DoesNotThrowAsync(async () =>
            await Client.Invoices.DownloadXmlAsync(new DownloadXmlInvoicesRequest { Id = "id" })
        );
    }

    [NUnit.Framework.Test]
    public void MockServerTest_2()
    {
        Server
            .Given(
                WireMock.RequestBuilders.Request.Create().WithPath("/v1/invoices/id/xml").UsingGet()
            )
            .RespondWith(WireMock.ResponseBuilders.Response.Create().WithStatusCode(200));

        Assert.DoesNotThrowAsync(async () =>
            await Client.Invoices.DownloadXmlAsync(new DownloadXmlInvoicesRequest { Id = "id" })
        );
    }
}
