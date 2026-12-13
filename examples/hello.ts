import { SupayClient } from "../sdks/typescript";

const supay = new SupayClient({
    baseUrl : "http://localhost:8081",
    apiKey: "sup_test_59d9bb98_0a0ab27f13a238de194f434e59800d1b",
});

async function main() {
    const actual = await supay.invoices.get({ id: "c1fb941f-36bc-4531-9e37-8f3b87293d47" });
    console.log(actual.status);

}

main().catch((err) => {
    console.error(err);
});