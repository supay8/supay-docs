# Supay Docs

Documentación de Supay para `docs.supay.dev`, construida con Fern. Las guías están en español y siguen el recorrido de configuración → sandbox → emisión → consulta.

## Contenido

- **Inicio:** accesos a las guías y los nueve grupos de documentos.
- **Guías:** empresa, claves de acceso, emisión, consulta, anulación y contingencia.
- **Sectores:** Compra-Venta, Servicios Básicos, Alquiler de Bienes Inmuebles, Seguros, Hospitales/Clínicas, Exportación de Servicios, Hoteles, Sectores Educativos y Notas de Crédito-Débito (24 y 47).
- **Sandbox:** configuración del ambiente `PILOTO` y lista de pruebas.
- **SDK:** estado del cliente TypeScript y ejemplos de uso.

## Estructura

```text
fern/
  docs.yml                   # Navegación, tema y redirecciones
  style.css                  # Estilos compartidos y portada adaptable
  docs/pages/                # Guías MDX
  assets/                    # Identidad visual
  fonts/                     # Fuentes locales
  fern.config.json           # Organización y versión de Fern
  generators.yml             # Generación del SDK
  supay-v1.openapi.yml        # Contrato canónico de la API
sdks/typescript/              # Código generado; no editar a mano
```

## Revisar los cambios

Con Fern CLI instalado:

```bash
fern check
fern docs broken-links
fern docs dev
```

La vista previa muestra la documentación local. Revisa portada, sectores, sandbox, navegación, ejemplos y presentación en móvil y en los temas claro/oscuro.

La documentación usa `PILOTO` para las pruebas. La URL de la API depende de la instancia; el contrato local usa `http://localhost:8081`. El ambiente SIAT se configura en la empresa.

## SDK

El repositorio contiene el código TypeScript generado. Aún no incluye `package.json`, configuración de compilación ni un paquete listo para instalar desde npm. Los ejemplos de `@supay/sdk` requieren que el equipo consumidor prepare ese paquete; REST puede utilizarse directamente.

Para regenerar el código tras un cambio del contrato:

```bash
fern generate --local --group local --force
```

## Publicación

La vista previa local no publica cambios. Usa el flujo de publicación de la organización Supay en Fern para actualizar `docs.supay.dev`.
