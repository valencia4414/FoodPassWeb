# Pruebas de Integración — FoodPass (Web ↔ API ↔ Móvil)

## Ubicación

- **Suite de regresión API / integración general:** `PRUEBAS_INTEGRACION/test_integracion_completa.php`
- **Suite bidireccional Web/API/Móvil:** `PRUEBAS_INTEGRACION/PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php`
- **Documentación PDF (pruebas, errores y capturas):** `PRUEBAS_INTEGRACION/PRUEBA_DE_INTEGRACION/Documentacion_Pruebas_y_Solucion_Errores_FoodPass.pdf`
- **Informe con normas APA 7 (PDF):** `PRUEBAS_INTEGRACION/PRUEBA_DE_INTEGRACION/Documentacion_Pruebas_FoodPass_APA.pdf`
- **Informe con normas APA 7 (Word):** `PRUEBAS_INTEGRACION/Informe_APA_Pruebas_Integracion_FoodPass.docx`
- **Base de datos unificada:** `database/foodpass_unificada_2.4.sql`

## Requisitos

- Laravel corriendo en `http://127.0.0.1:8000`.
- MySQL con la base de datos `foodpass_v2_db`.
- Importar `database/foodpass_unificada_2.4.sql` si se parte de cero.
- PHP 8.3 con extensiones `curl`, `pdo_mysql` y `mbstring`.

## Ejecución

```bash
php PRUEBAS_INTEGRACION/test_integracion_completa.php
php PRUEBAS_INTEGRACION/PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php
```

Los resultados se guardan automáticamente en:

- `PRUEBAS_INTEGRACION/resultados_integracion_*.json`
- `PRUEBAS_INTEGRACION/PRUEBA_DE_INTEGRACION/resultados/resultados_bidireccional_*.json`

## Cobertura

| Módulo | Descripción |
|---|---|
| 0 | Entorno unificado, healthcheck y autenticación Web/API |
| 1 | Admin crea/edita platillos desde el API → la Web lo refleja |
| 2 | Admin crea/edita platillos desde la Web → el API/Móvil lo refleja |
| 3 | Pedido creado en Móvil/API → visible y gestionado en la Web |
| 4 | Seguridad del detalle de pedidos (401/403/200) |
| 5 | Beneficiarios creados/activados desde API y Web, con rol y notificación |
| 6 | QR generado en Móvil → validado en Web/API; QR expirado y reutilizado |
| 7 | Seguridad de tokens JWT y autenticación |

La suite bidireccional realiza login real en la Web con cookies y CSRF, envía formularios reales del panel administrativo y comprueba cada cambio consultando la API y la base de datos. Al finalizar elimina los usuarios, pedidos, canjes, notificaciones y platillos de prueba, y restaura el stock del platillo utilizado.

## Resultados de la última ejecución

| Suite | Casos | Aprobadas | Fallidas | Omitidas |
|---|---:|---:|---:|---:|
| Regresión API / integración | 58 | 58 | 0 | 0 |
| Bidireccional Web/API/Móvil | 68 | 68 | 0 | 0 |
| **Total** | **126** | **126** | **0** | **0** |

## Errores corregidos

1. **ERR-01** — Token JWT manipulado aceptado como administrador → validación de firma HMAC, expiración y sesión.
2. **ERR-02** — Precio/total de pedido manipulados por el cliente → cálculo en servidor con precio de la BD.
3. **ERR-03** — QR expirado validado como entregado → regla de vigencia y respuesta 410.
4. **ERR-04** — Detalle de pedidos público (IDOR) → ruta autenticada y validación de dueño/admin.
5. **ERR-05** — Validaciones de API devolvían HTML/302 → respuestas JSON para `/api/*`.
6. **ERR-06** — Cambios del admin Web sin notificación/rol → `CrossPlatformSyncService`.
7. **ERR-07** — Esquemas SQL Web/Móvil incompatibles → base unificada y healthcheck.
8. **ERR-08** — Fallback de contraseñas demo demasiado amplio → restringido a local/testing.

El detalle completo, con capturas antes/después, está en:
`PRUEBAS_INTEGRACION/PRUEBA_DE_INTEGRACION/Documentacion_Pruebas_y_Solucion_Errores_FoodPass.pdf`.

## Base de datos

El esquema unificado contiene 26 tablas e incluye:

- Tablas Web: usuarios, roles, platillos, pedidos, detalle_pedidos, canjes, beneficiarios, notificaciones, auditoría.
- Tablas Móvil: `qr_tokens`, `push_tokens`, `sesiones_activas`, `historial_inicios`.
- Campos clave: `platillos.precio`, `platillos.stock`, `platillos.momento`, `usuarios.ficha`, `usuarios.tipo_comida`.

Diagnóstico rápido:

```bash
curl http://127.0.0.1:8000/api/system/health
```
