import { mkdir, writeFile } from "node:fs/promises";
import { SupayClient, SupayError, type Supay } from "../sdks/typescript";

const BASE_URL = "http://localhost:8081";
const API_KEY = "sup_live_6888aa04_333a2695eef200422ca00fedea51ae2f";
const POS_ID = "1e81b8f4-81e8-4e2b-8346-6eafb0b249d2";
const INVOICE_ID = ""; // Para consultar una factura existente
const RUN_SETUP = false;
const EMIT_TEST_INVOICE = true;
const DOWNLOAD_FILES = false;

const supay = new SupayClient({
    baseUrl: BASE_URL,
    apiKey: API_KEY,
});

async function main(): Promise<void> {
    console.log("1. Salud de la API");
    console.log(await supay.system.healthCheck());

    console.log("2. Puntos de venta");
    const posList = await supay.pos.list();
    console.log(posList);

    const pos = posList.items?.find((item) => item.id === POS_ID);
    if (!pos) {
        throw new Error(`No se encontró el punto de venta ${POS_ID}.`);
    }

    let readyForEmission: boolean | undefined;
    if (pos.companyId) {
        const readiness = await supay.catalogs.getReadiness({
            id: pos.companyId,
            posId: POS_ID,
        });
        readyForEmission = readiness.ready;
        console.log("3. Preparación para emitir");
        console.log(readiness);
    }

    if (RUN_SETUP) {
        console.log("4. Setup SIAT y sincronización de catálogos");
        const setup = await supay.siat.setup({ posId: POS_ID }, { maxRetries: 0 });
        console.log(setup);
        if (!setup.readiness?.ready) {
            throw new Error(`El POS aún no está listo: ${setup.readiness?.missing?.join(", ")}`);
        }
        readyForEmission = setup.readiness.ready;
    }

    let invoiceId = INVOICE_ID;
    if (EMIT_TEST_INVOICE) {
        if (readyForEmission === false) {
            throw new Error("El POS no está listo para emitir. Revisa la preparación y ejecuta RUN_SETUP.");
        }
        const request: Supay.MinimalInvoiceRequest = {
            posId: POS_ID,
            sector: "1",
            customer: {
                documentType: "CI",
                documentNumber: "1234567",
                name: "Cliente de prueba",
            },
            items: [{
                sku: "PRODUCTO-001",
                description: "Producto de prueba",
                codigoActividad: "8549100",
                codigoProductoSin: 1004386,
                unidadMedida: 58,
                quantity: 1,
                price: 150,
            }],
        };

        console.log("5. Emitiendo factura de prueba");
        const invoice = await supay.invoices.emit(request, { maxRetries: 0 });
        invoiceId = invoice.id;
        console.log({ id: invoice.id, status: invoice.status, cuf: invoice.cuf });
    }

    if (!invoiceId) {
        console.log("Configura INVOICE_ID o activa EMIT_TEST_INVOICE para consultar una factura.");
        return;
    }

    console.log("6. Consultando factura");
    const invoice = await supay.invoices.get({ id: invoiceId });
    console.log({ id: invoice.id, status: invoice.status, cuf: invoice.cuf });

    console.log("7. Estado SIAT");
    const siatStatus = await supay.invoices.getSiatStatus({ id: invoiceId });
    console.log({ status: siatStatus.status, messages: siatStatus.siatMensajes });

    if (DOWNLOAD_FILES) {
        const safeId = invoiceId.replace(/[^a-zA-Z0-9._-]/g, "_");

        console.log("8. Descargando XML");
        const xml = await supay.fetch(`/v1/invoices/${encodeURIComponent(invoiceId)}/xml`);
        if (!xml.ok) {
            throw new Error(`Error descargando XML: HTTP ${xml.status} ${await xml.text()}`);
        }
        await writeFile(`factura-${safeId}.xml`, new Uint8Array(await xml.arrayBuffer()));

        console.log("9. Descargando PDF");
        const pdf = await supay.invoices.downloadPdf({ id: invoiceId });
        await writeFile(`factura-${safeId}.pdf`, new Uint8Array(await pdf.arrayBuffer()));
    }
}

main().catch((error: unknown) => {
    if (error instanceof SupayError) {
        console.error("Error de Supay:", {
            message: error.message,
            statusCode: error.statusCode,
            requestId: error.requestId,
            body: error.body,
        });
    } else {
        console.error("Error ejecutando el ejemplo:", error);
    }
});
