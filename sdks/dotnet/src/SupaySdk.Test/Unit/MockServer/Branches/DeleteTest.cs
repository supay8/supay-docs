using NUnit.Framework;
using SupaySdk;
using SupaySdk.Test.Unit.MockServer;

namespace SupaySdk.Test.Unit.MockServer.Branches;

[TestFixture]
[Parallelizable(ParallelScope.Self)]
public class DeleteTest : BaseMockServerTest
{
    [NUnit.Framework.Test]
    public void MockServerTest_1()
    {
        Server
            .Given(
                WireMock.RequestBuilders.Request.Create().WithPath("/v1/branches/id").UsingDelete()
            )
            .RespondWith(WireMock.ResponseBuilders.Response.Create().WithStatusCode(200));

        Assert.DoesNotThrowAsync(async () =>
            await Client.Branches.DeleteAsync(new DeleteBranchesRequest { Id = "id" })
        );
    }

    [NUnit.Framework.Test]
    public void MockServerTest_2()
    {
        Server
            .Given(
                WireMock.RequestBuilders.Request.Create().WithPath("/v1/branches/id").UsingDelete()
            )
            .RespondWith(WireMock.ResponseBuilders.Response.Create().WithStatusCode(200));

        Assert.DoesNotThrowAsync(async () =>
            await Client.Branches.DeleteAsync(new DeleteBranchesRequest { Id = "id" })
        );
    }
}
