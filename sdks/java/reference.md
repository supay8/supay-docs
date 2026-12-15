# Reference
## system
<details><summary><code>client.system.health() -> HealthStatus</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.system().health();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## branches
<details><summary><code>client.branches.list() -> BranchList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.branches().list(
    ListBranchesRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**companyId:** `Optional<String>` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.create(request) -> Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.branches().create(
    CreateBranchRequest
        .builder()
        .companyId("companyId")
        .name("name")
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**companyId:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**codigoSucursal:** `Optional<Integer>` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**address:** `Optional<String>` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.get(id) -> Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.branches().get(
    "id",
    GetBranchesRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.update(id, request) -> Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.branches().update(
    "id",
    UpdateBranchRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**codigoSucursal:** `Optional<Integer>` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `Optional<String>` 
    
</dd>
</dl>

<dl>
<dd>

**address:** `Optional<String>` 
    
</dd>
</dl>

<dl>
<dd>

**active:** `Optional<Boolean>` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.delete(id)</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.branches().delete(
    "id",
    DeleteBranchesRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## pos
<details><summary><code>client.pos.list() -> PointOfSaleList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.pos().list(
    ListPosRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**companyId:** `Optional<String>` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.create(request) -> PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.pos().create(
    CreatePosRequest
        .builder()
        .branchId("branchId")
        .name("name")
        .description("description")
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**branchId:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**description:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**tipoPuntoVenta:** `Optional<Integer>` 
    
</dd>
</dl>

<dl>
<dd>

**isActive:** `Optional<Boolean>` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.get(id) -> PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.pos().get(
    "id",
    GetPosRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.delete(id)</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.pos().delete(
    "id",
    DeletePosRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.update(id, request) -> PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.pos().update(
    "id",
    UpdatePosRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `Optional<String>` 
    
</dd>
</dl>

<dl>
<dd>

**description:** `Optional<String>` 
    
</dd>
</dl>

<dl>
<dd>

**branchId:** `Optional<String>` 
    
</dd>
</dl>

<dl>
<dd>

**tipoPuntoVenta:** `Optional<Integer>` 
    
</dd>
</dl>

<dl>
<dd>

**isActive:** `Optional<Boolean>` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## siat
<details><summary><code>client.siat.setup(request) -> SetupResult</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Deja el punto de venta listo para emitir en una sola llamada: solicita CUIS,
sincroniza catálogos y solicita CUFD. Puedes repetirlo sin riesgo: reutiliza lo vigente.

Un HTTP 200 no garantiza que todo salió bien: revisa `readiness.ready` y `errors`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().setup(
    SetupRequest
        .builder()
        .posId("posId")
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**posId:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.requestCuis(posId) -> CuisResult</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Fuerza la renovación del CUIS del punto de venta. Normalmente basta con `siat.setup`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().requestCuis(
    "posId",
    RequestCuisSiatRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**posId:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.requestCufd(posId) -> CufdResult</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Fuerza la renovación del CUFD (código diario). Requiere un CUIS vigente. Normalmente Supay lo renueva solo.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().requestCufd(
    "posId",
    RequestCufdSiatRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**posId:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.syncCatalogs(posId) -> SyncSummary</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Descarga del SIAT los catálogos de códigos del punto de venta. Revisa `operations` y `errors` en la respuesta.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().syncCatalogs(
    "posId",
    SyncCatalogsSiatRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**posId:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**operation:** `Optional<String>` — Sincroniza solo esta operación. Si se omite, sincroniza todo.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.registerEvent(posId, request) -> SignificantEventResult</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Informa al SIAT un periodo sin conexión (evento significativo). Necesario antes de enviar facturas `OFFLINE` en un paquete.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().registerEvent(
    "posId",
    SignificantEventRequest
        .builder()
        .codigoMotivoEvento(1)
        .descripcion("descripcion")
        .cufdEvento("cufdEvento")
        .fechaHoraInicioEvento(OffsetDateTime.parse("2024-01-15T09:30:00Z"))
        .fechaHoraFinEvento(OffsetDateTime.parse("2024-01-15T09:30:00Z"))
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**posId:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**codigoMotivoEvento:** `Integer` 
    
</dd>
</dl>

<dl>
<dd>

**descripcion:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**cufdEvento:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**fechaHoraInicioEvento:** `OffsetDateTime` 
    
</dd>
</dl>

<dl>
<dd>

**fechaHoraFinEvento:** `OffsetDateTime` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.sendPackage(posId, request) -> PackageResult</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Envía al SIAT las facturas que quedaron `OFFLINE`. No crea facturas nuevas.
Guarda el `batchId` de la respuesta y valídalo con `siat.validatePackage`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().sendPackage(
    "posId",
    PackageRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**posId:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**invoiceIds:** `Optional<List<String>>` — Si se omite, se envían las facturas OFFLINE pendientes del POS (contingencia).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.validatePackage(batchId) -> PackageResult</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Consulta al SIAT el resultado de un paquete. Después consulta cada factura por su `id`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().validatePackage(
    "batchId",
    ValidatePackageSiatRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**batchId:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.sendBulk(posId, request) -> PackageResult</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Envía un lote de facturas `PENDING`. Es la única vía para el sector 30.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().sendBulk(
    "posId",
    BulkRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**posId:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**invoiceIds:** `Optional<List<String>>` — Si se omite, se envían las facturas PENDING del POS (emisión masiva sector 30).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.validateBulk(batchId) -> PackageResult</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Consulta al SIAT el resultado de un lote masivo.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().validateBulk(
    "batchId",
    ValidateBulkSiatRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**batchId:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.listCatalogs() -> Map&amp;lt;String, SiatCatalogResult&amp;gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Todos los catálogos sincronizados, agrupados por tipo.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().listCatalogs();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.getCatalog(tipo) -> SiatCatalogResult</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Un catálogo sincronizado, por su tipo.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.siat().getCatalog(
    "tipo",
    GetCatalogSiatRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**tipo:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## catalogs
<details><summary><code>client.catalogs.getReadiness(companyId) -> CatalogReadiness</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Indica si el punto de venta tiene todo listo para emitir (`ready`) y, si no, qué falta (`missing`).
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.catalogs().getReadiness(
    "companyId",
    GetReadinessCatalogsRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**companyId:** `String` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**posId:** `Optional<String>` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.catalogs.searchProducts(companyId) -> SyncPagingIterable&amp;lt;SinProduct&amp;gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Busca el `codigoProductoSin` que corresponde a lo que vendes.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.catalogs().searchProducts(
    "companyId",
    SearchProductsCatalogsRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**companyId:** `String` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**codigoActividad:** `Optional<String>` — Solo productos de esta actividad.
    
</dd>
</dl>

<dl>
<dd>

**q:** `Optional<String>` — Texto a buscar en la descripción.
    
</dd>
</dl>

<dl>
<dd>

**limit:** `Optional<Integer>` 
    
</dd>
</dl>

<dl>
<dd>

**offset:** `Optional<Integer>` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.catalogs.getEmissionBootstrap(companyId) -> EmisionBootstrapResult</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

En una sola llamada: actividades, sectores, leyendas, monedas, métodos de pago,
unidades de medida, tipos de documento y motivos de anulación.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.catalogs().getEmissionBootstrap(
    "companyId",
    GetEmissionBootstrapCatalogsRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**companyId:** `String` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**codigoActividad:** `Optional<String>` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## invoices
<details><summary><code>client.invoices.list() -> SyncPagingIterable&amp;lt;Invoice&amp;gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Devuelve una página de facturas de tu empresa, de la más reciente a la más antigua.
Úsalo para encontrar una factura cuando no tienes su `id` (por ejemplo, tras un corte
de conexión) antes de volver a emitir.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().list(
    ListInvoicesRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**posId:** `Optional<String>` — Solo facturas de este punto de venta.
    
</dd>
</dl>

<dl>
<dd>

**status:** `Optional<String>` — Uno o varios estados separados por coma, por ejemplo `PENDING,OFFLINE`.
    
</dd>
</dl>

<dl>
<dd>

**q:** `Optional<String>` — Busca por número
    
</dd>
</dl>

<dl>
<dd>

**from:** `Optional<OffsetDateTime>` — Desde esta fecha (RFC3339).
    
</dd>
</dl>

<dl>
<dd>

**to:** `Optional<OffsetDateTime>` — Hasta esta fecha (RFC3339).
    
</dd>
</dl>

<dl>
<dd>

**limit:** `Optional<Integer>` — Facturas por página (máximo 200).
    
</dd>
</dl>

<dl>
<dd>

**offset:** `Optional<Integer>` — Cuántas facturas saltar.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.create(request) -> Invoice</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Guarda la factura en estado `PENDING` sin enviarla al SIAT. Emítela después
con `invoices.emitDraft`. Para el caso normal usa `invoices.emit`, que hace
ambas cosas en una llamada.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().create(
    EmitInvoiceRequest
        .builder()
        .posId("posId")
        .customer(
            CustomerInput
                .builder()
                .documentNumber("documentNumber")
                .name("name")
                .build()
        )
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `EmitInvoiceRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.emit(request) -> Invoice</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Valida, crea y envía la factura al SIAT en una sola llamada.

Lee `status` en la respuesta:
- `ACCEPTED`: aceptada. Guarda `id` y `cuf`.
- `OBSERVED`: recibida con observaciones (ver `siatMensajes`).
- `OFFLINE`: el SIAT no respondió; la factura quedó firmada en contingencia
  y se enviará en un paquete (`contingencyEventId`).

**Cada llamada crea una factura nueva** y nunca se reintenta automáticamente.
Si no recibes respuesta, busca la factura con `invoices.list` antes de repetir.
Si un error trae `error.invoiceId`, la factura ya existe.

El sector 30 no se emite aquí: usa `siat.sendBulk`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().emit(
    EmitInvoiceRequest
        .builder()
        .posId("5226da47-74da-4b27-a26d-892c62fa6d26")
        .customer(
            CustomerInput
                .builder()
                .documentNumber("1234567")
                .name("Cliente de prueba")
                .documentType(DocumentType.CI)
                .build()
        )
        .items(
            Optional.of(
                Arrays.asList(
                    InvoiceItemInput
                        .builder()
                        .sku("PRODUCTO-001")
                        .description("Producto de prueba")
                        .codigoProductoSin(5113100L)
                        .unidadMedida(58)
                        .quantity(1.0)
                        .price(150.0)
                        .codigoActividad("101010")
                        .build()
                )
            )
        )
        .sector("1")
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**request:** `EmitInvoiceRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.listSectors() -> List&amp;lt;SectorProfile&amp;gt;</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Perfiles de todos los sectores: qué campos acepta `data` (`camposDatosSector`) y
`items[].data` (`camposDatosSectorDetalle`), cuáles son obligatorios y si están
habilitados para tu empresa (`habilitado`).
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().listSectors();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.emitDraft(id) -> Invoice</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Emite una factura `PENDING` creada con `invoices.create`. No crea una factura nueva.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().emitDraft(
    "id",
    EmitDraftInvoicesRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.get(id) -> Invoice</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Devuelve la factura guardada en Supay. Úsalo para conocer su `status` sin crear otra.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().get(
    "id",
    GetInvoicesRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**include:** `Optional<String>` — Datos extra separados por coma: `xml`, `company`, `pos`, `cufd`, `archivo` o `all`.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.getSiatStatus(id) -> Invoice</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Pregunta al SIAT por la factura y actualiza su `status`. Útil cuando el resultado de la emisión no fue claro.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().getSiatStatus(
    "id",
    GetSiatStatusInvoicesRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**include:** `Optional<String>` — Datos extra separados por coma: `xml`, `company`, `pos`, `cufd`, `archivo` o `all`.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.annul(id, request) -> Invoice</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Anula una factura emitida. `codigoMotivo` sale del catálogo `motivosAnulacion` (`catalogs.getEmissionBootstrap`).
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().annul(
    "id",
    AnnulRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>

<dl>
<dd>

**codigoMotivo:** `Optional<Integer>` — Código del motivo de anulación (catálogo `motivosAnulacion`).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.revertAnnul(id) -> Invoice</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Deja sin efecto la anulación de una factura `CANCELLED`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().revertAnnul(
    "id",
    RevertAnnulInvoicesRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.downloadXml(id) -> InputStream</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

XML firmado de la factura. Si aún no existe responde 409; consulta la factura y vuelve a intentar. No vuelvas a emitir.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().downloadXml(
    "id",
    DownloadXmlInvoicesRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.downloadPdf(id) -> InputStream</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Representación imprimible de la factura, lista para enviar al cliente.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```java
client.invoices().downloadPdf(
    "id",
    DownloadPdfInvoicesRequest
        .builder()
        .build()
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**id:** `String` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

