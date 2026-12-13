# Reference
## system
<details><summary><code>client.system.<a href="src/supay/system/client.py">health_check</a>() -> HealthStatus</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.system.health_check()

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

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## branches
<details><summary><code>client.branches.<a href="src/supay/branches/client.py">list</a>(...) -> BranchList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.branches.list()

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

**company_id:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.<a href="src/supay/branches/client.py">create</a>(...) -> Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.branches.create(
    company_id="companyId",
    name="name",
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

**company_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**codigo_sucursal:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**address:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.<a href="src/supay/branches/client.py">get</a>(...) -> Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.branches.get(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.<a href="src/supay/branches/client.py">update</a>(...) -> Branch</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.branches.update(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**codigo_sucursal:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**address:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**active:** `typing.Optional[bool]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.branches.<a href="src/supay/branches/client.py">delete</a>(...)</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.branches.delete(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## pos
<details><summary><code>client.pos.<a href="src/supay/pos/client.py">list</a>(...) -> PointOfSaleList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.pos.list()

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

**company_id:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.<a href="src/supay/pos/client.py">create</a>(...) -> PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.pos.create(
    branch_id="branchId",
    name="name",
    description="description",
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

**branch_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**description:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**tipo_punto_venta:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**is_active:** `typing.Optional[bool]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.<a href="src/supay/pos/client.py">get</a>(...) -> PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.pos.get(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.<a href="src/supay/pos/client.py">delete</a>(...)</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.pos.delete(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.pos.<a href="src/supay/pos/client.py">update</a>(...) -> PointOfSale</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.pos.update(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**name:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**description:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**branch_id:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**tipo_punto_venta:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**is_active:** `typing.Optional[bool]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## siat
<details><summary><code>client.siat.<a href="src/supay/siat/client.py">setup</a>(...) -> SetupResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.setup(
    pos_id="posId",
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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py">request_cuis</a>(...) -> CuisResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.request_cuis(
    pos_id="posId",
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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py">request_cufd</a>(...) -> CufdResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.request_cufd(
    pos_id="posId",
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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py">sync_catalogs</a>(...) -> SyncSummary</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.sync_catalogs(
    pos_id="posId",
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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**operation:** `typing.Optional[str]` — Si se omite sincroniza todo; si no solo esa operación.
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py">register_significant_event</a>(...) -> SignificantEventResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment
import datetime

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.register_significant_event(
    pos_id="posId",
    codigo_motivo_evento=1,
    descripcion="descripcion",
    cufd_evento="cufdEvento",
    fecha_hora_inicio_evento=datetime.datetime.fromisoformat("2024-01-15T09:30:00+00:00"),
    fecha_hora_fin_evento=datetime.datetime.fromisoformat("2024-01-15T09:30:00+00:00"),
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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**codigo_motivo_evento:** `int` 
    
</dd>
</dl>

<dl>
<dd>

**descripcion:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**cufd_evento:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**fecha_hora_inicio_evento:** `datetime.datetime` 
    
</dd>
</dl>

<dl>
<dd>

**fecha_hora_fin_evento:** `datetime.datetime` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py">send_package</a>(...) -> PackageResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.send_package(
    pos_id="posId",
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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**invoice_ids:** `typing.Optional[typing.List[str]]` — Si se omite, se envían las facturas OFFLINE pendientes del POS (contingencia).
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py">validate_package</a>(...) -> PackageResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.validate_package(
    batch_id="batchId",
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

**batch_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py">send_bulk</a>(...) -> PackageResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.send_bulk(
    pos_id="posId",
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

**pos_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**invoice_ids:** `typing.Optional[typing.List[str]]` — Si se omite, se envían las facturas PENDING del POS (emisión masiva sector 30).
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py">validate_bulk</a>(...) -> PackageResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.validate_bulk(
    batch_id="batchId",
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

**batch_id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py">list_catalogs</a>() -> SiatCatalogsAll</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.list_catalogs()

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

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.siat.<a href="src/supay/siat/client.py">get_catalog</a>(...) -> SiatCatalogResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.siat.get_catalog(
    tipo="tipo",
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

**tipo:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## catalogs
<details><summary><code>client.catalogs.<a href="src/supay/catalogs/client.py">get_readiness</a>(...) -> CatalogReadiness</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.catalogs.get_readiness(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**pos_id:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.catalogs.<a href="src/supay/catalogs/client.py">list_productos_sin</a>(...) -> ProductosSinResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.catalogs.list_productos_sin(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**codigo_actividad:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**q:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**limit:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**offset:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.catalogs.<a href="src/supay/catalogs/client.py">get_emision_bootstrap</a>(...) -> EmisionBootstrapResult</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.catalogs.get_emision_bootstrap(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**codigo_actividad:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## invoices
<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">list</a>(...) -> InvoiceList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.list()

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

**pos_id:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**status:** `typing.Optional[str]` — Uno o varios estados separados por coma.
    
</dd>
</dl>

<dl>
<dd>

**q:** `typing.Optional[str]` 
    
</dd>
</dl>

<dl>
<dd>

**from:** `typing.Optional[datetime.datetime]` 
    
</dd>
</dl>

<dl>
<dd>

**to:** `typing.Optional[datetime.datetime]` 
    
</dd>
</dl>

<dl>
<dd>

**limit:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**offset:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">create</a>(...) -> Invoice</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Persiste una factura en estado PENDING sin enviarla al SIAT.
Para crear y emitir en una sola llamada usa `/v1/invoices/emit`.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay, MinimalInvoiceCustomer
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.create(
    pos_id="posId",
    customer=MinimalInvoiceCustomer(
        document_number="documentNumber",
        name="name",
    ),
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

**request:** `MinimalInvoiceRequest` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">emit</a>(...) -> Invoice</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

ACCEPTED/OBSERVED: respuesta SIAT. OFFLINE: timeout/caída, trae XML
firmado + contingencyEventId. REJECTED: corregir y crear una factura nueva.
No hay Idempotency-Key: ante timeout sin respuesta, concilie consultando
las facturas del POS por fecha antes de reintentar. Si la respuesta trae
`Location` o `error.invoiceId`, la factura ya existe. Sector 30 -> 400.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay, MinimalInvoiceCustomer
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.emit(
    pos_id="posId",
    customer=MinimalInvoiceCustomer(
        document_number="documentNumber",
        name="name",
    ),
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

**request:** `MinimalInvoiceRequest` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">list_sectors</a>() -> SectorList</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.list_sectors()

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

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">emit_by_id</a>(...) -> Invoice</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Emite una factura PENDING ya creada con POST /v1/invoices.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.emit_by_id(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">get</a>(...) -> Invoice</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.get(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**include:** `typing.Optional[str]` — xml,company,pos,cufd,archivo,all.
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">get_siat_status</a>(...) -> Invoice</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.get_siat_status(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**include:** `typing.Optional[str]` — xml,company,pos,cufd,archivo,all.
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">annul</a>(...) -> Invoice</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.annul(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**codigo_motivo:** `typing.Optional[int]` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">revert_annul</a>(...) -> Invoice</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.revert_annul(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">download_xml</a>(...)</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.download_xml(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>client.invoices.<a href="src/supay/invoices/client.py">download_pdf</a>(...) -> typing.Iterator[bytes]</code></summary>
<dl>
<dd>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```python
from supay import Supay
from supay.environment import SupayEnvironment

client = Supay(
    api_key="<value>",
    environment=SupayEnvironment.DEFAULT,
)

client.invoices.download_pdf(
    id="id",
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

**id:** `str` 
    
</dd>
</dl>

<dl>
<dd>

**request_options:** `typing.Optional[RequestOptions]` — Request-specific configuration.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

