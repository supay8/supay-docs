# Reference
## system
<details><summary><code>client.System.Health() -> *supay.HealthStatus</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
_, err := client.System.Health(
    context.TODO(),
)
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## branches
<details><summary><code>client.Branches.List() -> *supay.BranchList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
request := &supay.ListBranchesRequest{}
_, err := client.Branches.List(
    context.TODO(),
    request,
)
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

**companyID:** `*string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Branches.Create(request) -> *supay.Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
request := &supay.CreateBranchRequest{
    CompanyID: "companyId",
    Name: "name",
}
_, err := client.Branches.Create(
    context.TODO(),
    request,
)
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

**companyID:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**codigoSucursal:** `*int` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**address:** `*string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Branches.Get(ID) -> *supay.Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
request := &supay.GetBranchesRequest{
    ID: "id",
}
_, err := client.Branches.Get(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Branches.Update(ID, request) -> *supay.Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
request := &supay.UpdateBranchRequest{
    ID: "id",
}
_, err := client.Branches.Update(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**codigoSucursal:** `*int` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `*string` 
    
</dd>
</dl>

<dl>
<dd>

**address:** `*string` 
    
</dd>
</dl>

<dl>
<dd>

**active:** `*bool` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Branches.Delete(ID) -> error</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
request := &supay.DeleteBranchesRequest{
    ID: "id",
}
err := client.Branches.Delete(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## pos
<details><summary><code>client.Pos.List() -> *supay.PointOfSaleList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
request := &supay.ListPosRequest{}
_, err := client.Pos.List(
    context.TODO(),
    request,
)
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

**companyID:** `*string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Pos.Create(request) -> *supay.PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
request := &supay.CreatePosRequest{
    BranchID: "branchId",
    Name: "name",
    Description: "description",
}
_, err := client.Pos.Create(
    context.TODO(),
    request,
)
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

**branchID:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**description:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**tipoPuntoVenta:** `*int` 
    
</dd>
</dl>

<dl>
<dd>

**isActive:** `*bool` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Pos.Get(ID) -> *supay.PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
request := &supay.GetPosRequest{
    ID: "id",
}
_, err := client.Pos.Get(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Pos.Delete(ID) -> error</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
request := &supay.DeletePosRequest{
    ID: "id",
}
err := client.Pos.Delete(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Pos.Update(ID, request) -> *supay.PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```go
request := &supay.UpdatePosRequest{
    ID: "id",
}
_, err := client.Pos.Update(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `*string` 
    
</dd>
</dl>

<dl>
<dd>

**description:** `*string` 
    
</dd>
</dl>

<dl>
<dd>

**branchID:** `*string` 
    
</dd>
</dl>

<dl>
<dd>

**tipoPuntoVenta:** `*int` 
    
</dd>
</dl>

<dl>
<dd>

**isActive:** `*bool` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## siat
<details><summary><code>client.Siat.Setup(request) -> *supay.SetupResult</code></summary>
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

```go
request := &supay.SetupRequest{
    PosID: "posId",
}
_, err := client.Siat.Setup(
    context.TODO(),
    request,
)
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

**posID:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.RequestCuis(PosID) -> *supay.CuisResult</code></summary>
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

```go
request := &supay.RequestCuisSiatRequest{
    PosID: "posId",
}
_, err := client.Siat.RequestCuis(
    context.TODO(),
    request,
)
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

**posID:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.RequestCufd(PosID) -> *supay.CufdResult</code></summary>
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

```go
request := &supay.RequestCufdSiatRequest{
    PosID: "posId",
}
_, err := client.Siat.RequestCufd(
    context.TODO(),
    request,
)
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

**posID:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.SyncCatalogs(PosID) -> *supay.SyncSummary</code></summary>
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

```go
request := &supay.SyncCatalogsSiatRequest{
    PosID: "posId",
}
_, err := client.Siat.SyncCatalogs(
    context.TODO(),
    request,
)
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

**posID:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**operation:** `*string` — Sincroniza solo esta operación. Si se omite, sincroniza todo.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.RegisterEvent(PosID, request) -> *supay.SignificantEventResult</code></summary>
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

```go
request := &supay.SignificantEventRequest{
    PosID: "posId",
    CodigoMotivoEvento: 1,
    Descripcion: "descripcion",
    CufdEvento: "cufdEvento",
    FechaHoraInicioEvento: supay.MustParseDateTime(
        "2024-01-15T09:30:00Z",
    ),
    FechaHoraFinEvento: supay.MustParseDateTime(
        "2024-01-15T09:30:00Z",
    ),
}
_, err := client.Siat.RegisterEvent(
    context.TODO(),
    request,
)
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

**posID:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**codigoMotivoEvento:** `int` 
    
</dd>
</dl>

<dl>
<dd>

**descripcion:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**cufdEvento:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**fechaHoraInicioEvento:** `time.Time` 
    
</dd>
</dl>

<dl>
<dd>

**fechaHoraFinEvento:** `time.Time` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.SendPackage(PosID, request) -> *supay.PackageResult</code></summary>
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

```go
request := &supay.PackageRequest{
    PosID: "posId",
}
_, err := client.Siat.SendPackage(
    context.TODO(),
    request,
)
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

**posID:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**invoiceIDs:** `[]string` — Si se omite, se envían las facturas OFFLINE pendientes del POS (contingencia).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.ValidatePackage(BatchID) -> *supay.PackageResult</code></summary>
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

```go
request := &supay.ValidatePackageSiatRequest{
    BatchID: "batchId",
}
_, err := client.Siat.ValidatePackage(
    context.TODO(),
    request,
)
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

**batchID:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.SendBulk(PosID, request) -> *supay.PackageResult</code></summary>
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

```go
request := &supay.BulkRequest{
    PosID: "posId",
}
_, err := client.Siat.SendBulk(
    context.TODO(),
    request,
)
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

**posID:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**invoiceIDs:** `[]string` — Si se omite, se envían las facturas PENDING del POS (emisión masiva sector 30).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.ValidateBulk(BatchID) -> *supay.PackageResult</code></summary>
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

```go
request := &supay.ValidateBulkSiatRequest{
    BatchID: "batchId",
}
_, err := client.Siat.ValidateBulk(
    context.TODO(),
    request,
)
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

**batchID:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.ListCatalogs() -> supay.SiatCatalogsAll</code></summary>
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

```go
_, err := client.Siat.ListCatalogs(
    context.TODO(),
)
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Siat.GetCatalog(Tipo) -> *supay.SiatCatalogResult</code></summary>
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

```go
request := &supay.GetCatalogSiatRequest{
    Tipo: "tipo",
}
_, err := client.Siat.GetCatalog(
    context.TODO(),
    request,
)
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

**tipo:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## catalogs
<details><summary><code>client.Catalogs.GetReadiness(CompanyID) -> *supay.CatalogReadiness</code></summary>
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

```go
request := &supay.GetReadinessCatalogsRequest{
    CompanyID: "companyId",
}
_, err := client.Catalogs.GetReadiness(
    context.TODO(),
    request,
)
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

**companyID:** `string` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**posID:** `*string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Catalogs.SearchProducts(CompanyID) -> *supay.ProductosSinResult</code></summary>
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

```go
request := &supay.SearchProductsCatalogsRequest{
    CompanyID: "companyId",
}
_, err := client.Catalogs.SearchProducts(
    context.TODO(),
    request,
)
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

**companyID:** `string` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**codigoActividad:** `*string` — Solo productos de esta actividad.
    
</dd>
</dl>

<dl>
<dd>

**q:** `*string` — Texto a buscar en la descripción.
    
</dd>
</dl>

<dl>
<dd>

**limit:** `*int` 
    
</dd>
</dl>

<dl>
<dd>

**offset:** `*int` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Catalogs.GetEmissionBootstrap(CompanyID) -> *supay.EmisionBootstrapResult</code></summary>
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

```go
request := &supay.GetEmissionBootstrapCatalogsRequest{
    CompanyID: "companyId",
}
_, err := client.Catalogs.GetEmissionBootstrap(
    context.TODO(),
    request,
)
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

**companyID:** `string` — ID de la empresa.
    
</dd>
</dl>

<dl>
<dd>

**codigoActividad:** `*string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## invoices
<details><summary><code>client.Invoices.List() -> *supay.InvoiceList</code></summary>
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

```go
request := &supay.ListInvoicesRequest{}
_, err := client.Invoices.List(
    context.TODO(),
    request,
)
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

**posID:** `*string` — Solo facturas de este punto de venta.
    
</dd>
</dl>

<dl>
<dd>

**status:** `*string` — Uno o varios estados separados por coma, por ejemplo `PENDING,OFFLINE`.
    
</dd>
</dl>

<dl>
<dd>

**q:** `*string` — Busca por número
    
</dd>
</dl>

<dl>
<dd>

**from:** `*time.Time` — Desde esta fecha (RFC3339).
    
</dd>
</dl>

<dl>
<dd>

**to:** `*time.Time` — Hasta esta fecha (RFC3339).
    
</dd>
</dl>

<dl>
<dd>

**limit:** `*int` — Facturas por página (máximo 200).
    
</dd>
</dl>

<dl>
<dd>

**offset:** `*int` — Cuántas facturas saltar.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.Create(request) -> *supay.Invoice</code></summary>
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

```go
request := &supay.EmitInvoiceRequest{
    PosID: "posId",
    Customer: &supay.CustomerInput{
        DocumentNumber: "documentNumber",
        Name: "name",
    },
}
_, err := client.Invoices.Create(
    context.TODO(),
    request,
)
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

**request:** `*supay.EmitInvoiceRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.Emit(request) -> *supay.Invoice</code></summary>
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

```go
request := &supay.EmitInvoiceRequest{
    PosID: "5226da47-74da-4b27-a26d-892c62fa6d26",
    Customer: &supay.CustomerInput{
        DocumentType: supay.DocumentTypeCi.Ptr(),
        DocumentNumber: "1234567",
        Name: "Cliente de prueba",
    },
    Items: []*supay.InvoiceItemInput{
        &supay.InvoiceItemInput{
            Sku: "PRODUCTO-001",
            Description: "Producto de prueba",
            CodigoActividad: supay.String(
                "101010",
            ),
            CodigoProductoSin: int64(5113100),
            UnidadMedida: 58,
            Quantity: 1,
            Price: 150,
        },
    },
    Sector: supay.String(
        "1",
    ),
}
_, err := client.Invoices.Emit(
    context.TODO(),
    request,
)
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

**request:** `*supay.EmitInvoiceRequest` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.ListSectors() -> supay.SectorList</code></summary>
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

```go
_, err := client.Invoices.ListSectors(
    context.TODO(),
)
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.EmitDraft(ID) -> *supay.Invoice</code></summary>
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

```go
request := &supay.EmitDraftInvoicesRequest{
    ID: "id",
}
_, err := client.Invoices.EmitDraft(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.Get(ID) -> *supay.Invoice</code></summary>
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

```go
request := &supay.GetInvoicesRequest{
    ID: "id",
}
_, err := client.Invoices.Get(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**include:** `*string` — Datos extra separados por coma: `xml`, `company`, `pos`, `cufd`, `archivo` o `all`.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.GetSiatStatus(ID) -> *supay.Invoice</code></summary>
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

```go
request := &supay.GetSiatStatusInvoicesRequest{
    ID: "id",
}
_, err := client.Invoices.GetSiatStatus(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**include:** `*string` — Datos extra separados por coma: `xml`, `company`, `pos`, `cufd`, `archivo` o `all`.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.Annul(ID, request) -> *supay.Invoice</code></summary>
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

```go
request := &supay.AnnulRequest{
    ID: "id",
}
_, err := client.Invoices.Annul(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**codigoMotivo:** `*int` — Código del motivo de anulación (catálogo `motivosAnulacion`).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.RevertAnnul(ID) -> *supay.Invoice</code></summary>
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

```go
request := &supay.RevertAnnulInvoicesRequest{
    ID: "id",
}
_, err := client.Invoices.RevertAnnul(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.DownloadXML(ID) -> string</code></summary>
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

```go
request := &supay.DownloadXMLInvoicesRequest{
    ID: "id",
}
_, err := client.Invoices.DownloadXML(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.Invoices.DownloadPdf(ID) -> string</code></summary>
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

```go
request := &supay.DownloadPdfInvoicesRequest{
    ID: "id",
}
_, err := client.Invoices.DownloadPdf(
    context.TODO(),
    request,
)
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

**id:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

