# PRUEBA_DE_INTEGRACION — Evidencias y pruebas bidireccionales

Esta carpeta contiene la evidencia de la integración **Web ↔ API ↔ Móvil** de FoodPass.

## Contenido

| Archivo / carpeta | Descripción |
|---|---|
| `pruebas_integracion_web_api_movil.php` | Suite automatizada de 68 casos que ejecuta acciones reales en Web (sesión + CSRF), API (Bearer token) y MySQL. |
| `resultados/` | Resultados JSON de cada ejecución de la suite. |
| `Evidencias/errores/` | Capturas **antes** y **después** de los errores corregidos. |
| `Documentacion_Pruebas_y_Solucion_Errores_FoodPass.pdf` | Documento PDF con catálogo completo, tipos de prueba, resultados, errores, soluciones y capturas. |
| `Documentacion_Pruebas_FoodPass_APA.pdf` | Versión del informe con formato APA 7: portada académica, resumen, citas, referencias, tablas y figuras rotuladas. |
| `generar_documentacion_pdf.py` | Script que regenera el PDF técnico a partir de los JSON de resultados y las capturas. |
| `generar_documentacion_pdf_apa.py` | Script que regenera el PDF APA 7. |
| `generar_informe_apa_docx.py` | Script que regenera el informe APA en Word (`PRUEBAS_INTEGRACION/Informe_APA_Pruebas_Integracion_FoodPass.docx`). |
| `Casos_de_Prueba.xlsx` | Matriz de casos de prueba. |
| `Diagrama_de_Integracion.png` | Diagrama de la arquitectura Web/API/Móvil. |
| `Registro_de_Errores_y_Soluciones.docx` | Registro de los hallazgos detectados durante la integración y su estado. |
| `Informe_Prueba_de_Integracion.docx` | Informe de la prueba de integración Web/API/Móvil. |
| `Resultados_de_Pruebas.pdf` | Resultados consolidados de la ejecución de las suites. |

## Ejecución

```bash
php PRUEBAS_INTEGRACION/PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php
```

La suite:

1. Verifica el healthcheck y el esquema unificado.
2. Hace login real en la Web con CSRF y cookies.
3. Crea/edita/desactiva platillos desde API y Web, comprobando la visibilidad cruzada.
4. Crea pedidos desde la API, los gestiona desde el panel Web y verifica el polling y las notificaciones del usuario.
5. Crea/activa/desactiva/elimina beneficiarios desde API y Web, comprobando roles y notificaciones.
6. Genera QR en el Móvil, los valida en Web y API, y prueba QR expirados/reutilizados.
7. Verifica JWT manipulado, tokens ausentes, permisos 401/403 y validaciones 422.
8. Limpia todos los datos de prueba y restaura el stock del platillo usado.

## Resultado de referencia

- **68/68 pruebas aprobadas**
- **0 fallidas / 0 omitidas**
- Base de datos: `foodpass_v2_db`
- Servidor: `http://127.0.0.1:8000`

## Regenerar los documentos

```bash
python PRUEBAS_INTEGRACION/PRUEBA_DE_INTEGRACION/generar_documentacion_pdf.py
python PRUEBAS_INTEGRACION/PRUEBA_DE_INTEGRACION/generar_documentacion_pdf_apa.py
python PRUEBAS_INTEGRACION/PRUEBA_DE_INTEGRACION/generar_informe_apa_docx.py
```

Requieren `reportlab`, `matplotlib`, `python-docx` y las capturas en `Evidencias/errores/`. Los scripts toman automáticamente el JSON más reciente de `resultados/` y de `PRUEBAS_INTEGRACION/`, por lo que el informe APA y el informe técnico siempre reflejan la última ejecución.
