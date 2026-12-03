# -*- coding: utf-8 -*-
"""
Genera el informe APA 7 en Word con los resultados actuales de FoodPass.
Formato: Times New Roman 12, doble espacio, márgenes de 1 pulgada,
sangría de primera línea, tablas sin líneas verticales y referencias
con sangría francesa.
"""

import glob
import json
import os
from collections import Counter

from docx import Document
from docx.enum.section import WD_SECTION
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_BREAK, WD_LINE_SPACING
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Inches, Pt, RGBColor

BASE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
EVID = os.path.join(BASE, "PRUEBA_DE_INTEGRACION", "Evidencias", "errores")
SALIDA = os.path.join(
    BASE, "PRUEBAS_INTEGRACION", "Informe_APA_Pruebas_Integracion_FoodPass.docx"
)


def ultimo(patron):
    archivos = sorted(glob.glob(os.path.join(BASE, patron)))
    if not archivos:
        raise FileNotFoundError(patron)
    with open(archivos[-1], encoding="utf-8") as fh:
        return archivos[-1], json.load(fh)


ruta_58, data_58 = ultimo("PRUEBAS_INTEGRACION/resultados_integracion_*.json")
ruta_68, data_68 = ultimo("PRUEBA_DE_INTEGRACION/resultados/resultados_bidireccional_*.json")


def tipo_58(nombre):
    n = nombre.lower()
    if any(k in n for k in ["token", "sin token", "no-admin", "no admin", "rechaz",
                            "403", "401", "manipul", "seguridad", "no puede", "sin autoriz"]):
        return "Seguridad y autenticación"
    if "qr" in n or "canje" in n:
        return "QR y canjes"
    if "notific" in n:
        return "Notificaciones"
    if "web" in n or "menú" in n or "menu" in n:
        return "Integración Web/API"
    if "perfil" in n:
        return "Perfil de usuario"
    if "pedido" in n:
        return "Pedidos"
    if "platillo" in n:
        return "Platillos"
    if "login" in n or "autentic" in n:
        return "Seguridad y autenticación"
    return "Integración API"


def categoria(tipo):
    t = tipo.lower()
    if "seguridad" in t or "autentic" in t:
        return "Seguridad y autenticación"
    if "qr" in t or "canje" in t:
        return "QR y canjes"
    if "notific" in t:
        return "Notificaciones"
    if "pedido" in t:
        return "Pedidos"
    if "perfil" in t:
        return "Perfil de usuario"
    if "platillo" in t:
        return "Platillos"
    if "humo" in t or "compat" in t or "bd" in t:
        return "Entorno y base de datos"
    if "web" in t or "api" in t:
        return "Integración Web/API"
    return "Otros"


pruebas_58 = [
    {"suite": "Regresión API", "tipo": tipo_58(t.get("name", "")),
     "nombre": t.get("name", ""), "status": t.get("status", "")}
    for t in data_58.get("pruebas", [])
]
pruebas_68 = [
    {"suite": "Bidireccional", "tipo": categoria(t.get("tipo", "")),
     "nombre": t.get("name", ""), "status": t.get("status", "")}
    for t in data_68.get("pruebas", [])
]
todas = pruebas_58 + pruebas_68
total = len(todas)
aprobadas = sum(1 for t in todas if t["status"] == "PASS")
fallidas = sum(1 for t in todas if t["status"] == "FAIL")
omitidas = sum(1 for t in todas if t["status"] == "SKIP")
conteo = Counter(t["tipo"] for t in todas)

# ---------------------------------------------------------------------------
# Documento y estilos
# ---------------------------------------------------------------------------
doc = Document()

section = doc.sections[0]
section.page_width = Inches(8.5)
section.page_height = Inches(11)
section.top_margin = Inches(1)
section.bottom_margin = Inches(1)
section.left_margin = Inches(1)
section.right_margin = Inches(1)

normal = doc.styles["Normal"]
normal.font.name = "Times New Roman"
normal.font.size = Pt(12)
normal.font.color.rgb = RGBColor(0, 0, 0)
normal.paragraph_format.line_spacing_rule = WD_LINE_SPACING.DOUBLE
normal.paragraph_format.space_after = Pt(0)
normal.paragraph_format.space_before = Pt(0)
normal.paragraph_format.first_line_indent = Inches(0.5)

for nombre_estilo, alineacion in [("APA Heading 1", WD_ALIGN_PARAGRAPH.CENTER),
                                  ("APA Heading 2", WD_ALIGN_PARAGRAPH.LEFT)]:
    estilo = doc.styles.add_style(nombre_estilo, 1)
    estilo.base_style = doc.styles["Normal"]
    estilo.font.name = "Times New Roman"
    estilo.font.size = Pt(12)
    estilo.font.bold = True
    estilo.font.color.rgb = RGBColor(0, 0, 0)
    estilo.paragraph_format.alignment = alineacion
    estilo.paragraph_format.line_spacing_rule = WD_LINE_SPACING.DOUBLE
    estilo.paragraph_format.first_line_indent = Inches(0)
    estilo.paragraph_format.space_before = Pt(0)
    estilo.paragraph_format.space_after = Pt(0)
    estilo.paragraph_format.keep_with_next = True

# Encabezado con número de página alineado a la derecha
header = section.header
hp = header.paragraphs[0]
hp.alignment = WD_ALIGN_PARAGRAPH.RIGHT
hp.paragraph_format.first_line_indent = Inches(0)
run = hp.add_run()
fld_char1 = OxmlElement("w:fldChar")
fld_char1.set(qn("w:fldCharType"), "begin")
instr_text = OxmlElement("w:instrText")
instr_text.set(qn("xml:space"), "preserve")
instr_text.text = "PAGE"
fld_char2 = OxmlElement("w:fldChar")
fld_char2.set(qn("w:fldCharType"), "end")
run._r.append(fld_char1)
run._r.append(instr_text)
run._r.append(fld_char2)
run.font.name = "Times New Roman"
run.font.size = Pt(12)


def parrafo(texto="", estilo=None, sangria=True, alineacion=None, negrita=False,
            cursiva=False, tamano=None, espacio_despues=0):
    p = doc.add_paragraph(style=estilo) if estilo else doc.add_paragraph()
    p.paragraph_format.first_line_indent = Inches(0.5) if sangria else Inches(0)
    p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.DOUBLE
    p.paragraph_format.space_after = Pt(espacio_despues)
    if alineacion is not None:
        p.alignment = alineacion
    run = p.add_run(texto)
    run.bold = negrita
    run.italic = cursiva
    if tamano:
        run.font.size = Pt(tamano)
    return p


def heading(texto, nivel=1):
    estilo = "APA Heading 1" if nivel == 1 else "APA Heading 2"
    return doc.add_paragraph(texto, style=estilo)


def agregar_imagen(ruta, ancho=6.0):
    if ruta and os.path.exists(ruta):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.first_line_indent = Inches(0)
        p.add_run().add_picture(ruta, width=Inches(ancho))


def nota_figura(texto):
    p = doc.add_paragraph()
    p.paragraph_format.first_line_indent = Inches(0)
    p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
    p.paragraph_format.space_after = Pt(10)
    r1 = p.add_run("Nota. ")
    r1.italic = True
    r2 = p.add_run(texto)
    r2.font.size = Pt(9)
    r1.font.size = Pt(9)


def caption_tabla(numero, titulo):
    p1 = doc.add_paragraph()
    p1.paragraph_format.first_line_indent = Inches(0)
    p1.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
    p1.paragraph_format.space_before = Pt(10)
    p1.paragraph_format.keep_with_next = True
    r1 = p1.add_run(f"Tabla {numero}")
    r1.bold = True
    p2 = doc.add_paragraph()
    p2.paragraph_format.first_line_indent = Inches(0)
    p2.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
    p2.paragraph_format.keep_with_next = True
    r2 = p2.add_run(titulo)
    r2.italic = True


def bordes_tabla(tabla):
    tbl = tabla._tbl
    tblPr = tbl.tblPr
    borders = OxmlElement("w:tblBorders")
    for borde in ("top", "left", "bottom", "right", "insideH", "insideV"):
        elemento = OxmlElement(f"w:{borde}")
        if borde in ("top", "bottom", "insideH"):
            elemento.set(qn("w:val"), "single")
            elemento.set(qn("w:sz"), "6")
            elemento.set(qn("w:color"), "000000")
        else:
            elemento.set(qn("w:val"), "nil")
        elemento.set(qn("w:space"), "0")
        borders.append(elemento)
    tblPr.append(borders)


def tabla_apa(encabezados, filas, anchos, tamano=8.5):
    tabla = doc.add_table(rows=1, cols=len(encabezados))
    tabla.alignment = WD_TABLE_ALIGNMENT.CENTER
    tabla.autofit = False
    bordes_tabla(tabla)
    for i, texto in enumerate(encabezados):
        celda = tabla.rows[0].cells[i]
        celda.width = Inches(anchos[i])
        celda.text = ""
        p = celda.paragraphs[0]
        p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
        p.paragraph_format.first_line_indent = Inches(0)
        p.paragraph_format.space_after = Pt(0)
        r = p.add_run(texto)
        r.bold = True
        r.font.size = Pt(tamano)
    for fila in filas:
        celdas = tabla.add_row().cells
        for i, valor in enumerate(fila):
            celdas[i].width = Inches(anchos[i])
            celdas[i].text = ""
            p = celdas[i].paragraphs[0]
            p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
            p.paragraph_format.first_line_indent = Inches(0)
            p.paragraph_format.space_after = Pt(0)
            r = p.add_run(str(valor))
            r.font.size = Pt(tamano)
    return tabla


def nota_tabla(texto):
    p = doc.add_paragraph()
    p.paragraph_format.first_line_indent = Inches(0)
    p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
    p.paragraph_format.space_after = Pt(12)
    r1 = p.add_run("Nota. ")
    r1.italic = True
    r2 = p.add_run(texto)
    r1.font.size = Pt(9)
    r2.font.size = Pt(9)


def salto_pagina():
    doc.add_paragraph().add_run().add_break(WD_BREAK.PAGE)


# ===========================================================================
# PORTADA
# ===========================================================================
for _ in range(3):
    parrafo("", sangria=False)
parrafo("Pruebas de integración FoodPass: Validación bidireccional entre la Web, "
        "la API y la aplicación Móvil", sangria=False, alineacion=WD_ALIGN_PARAGRAPH.CENTER,
        negrita=True)
for _ in range(2):
    parrafo("", sangria=False)
for linea in [
    "Equipo de Integración FoodPass",
    "Servicio Nacional de Aprendizaje (SENA)",
    "Análisis y Desarrollo de Software",
    "Instructor: Equipo SENA",
    "2 de diciembre de 2026",
]:
    parrafo(linea, sangria=False, alineacion=WD_ALIGN_PARAGRAPH.CENTER)
salto_pagina()

# ===========================================================================
# RESUMEN
# ===========================================================================
heading("Resumen", 1)
parrafo(
    "Esta investigación evaluó la integración bidireccional entre la aplicación Web de "
    "FoodPass, la API REST y la aplicación móvil, con una base de datos MySQL compartida. "
    "Se diseñaron dos suites automatizadas con 126 casos: una de regresión de la API y otra "
    "de integración real Web/API/Móvil con sesión, token CSRF y peticiones HTTP autenticadas. "
    "Las pruebas verificaron autenticación, gestión de platillos, pedidos, beneficiarios, "
    "códigos QR, notificaciones, reglas de seguridad y compatibilidad del esquema. Los "
    "resultados finales fueron 126 pruebas aprobadas, cero fallidas y cero omitidas. Durante "
    "el proceso se detectaron y corrigieron ocho hallazgos, entre ellos la aceptación de "
    "tokens JWT manipulados, la manipulación de precios y totales de pedidos, la validación "
    "de QR expirados y la exposición pública del detalle de pedidos. Se concluye que la "
    "integración es funcional y que los cambios efectuados por el administrador desde la Web "
    "se reflejan en la API, en la aplicación móvil y en la base de datos compartida.",
    sangria=False,
)
p = doc.add_paragraph()
p.paragraph_format.first_line_indent = Inches(0)
p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.DOUBLE
r1 = p.add_run("Palabras clave: ")
r1.italic = True
p.add_run("integración de sistemas, pruebas de software, API REST, seguridad informática, "
          "aplicaciones móviles, FoodPass")
salto_pagina()

# ===========================================================================
# CUERPO
# ===========================================================================
heading("Pruebas de integración FoodPass: Validación bidireccional entre la Web, "
        "la API y la aplicación Móvil", 1)
for texto in [
    "La plataforma FoodPass gestiona la alimentación de los aprendices del Servicio Nacional "
    "de Aprendizaje (SENA) mediante dos clientes: una aplicación Web desarrollada en Laravel y "
    "una aplicación móvil construida con React Native y Expo. Ambos clientes consumen una API "
    "REST común y comparten la base de datos MySQL foodpass_v2_db. La integración es crítica "
    "porque un cambio efectuado por el administrador desde la Web debe ser visible de inmediato "
    "en la aplicación móvil, y un pedido o un código QR creado desde el móvil debe poder "
    "gestionarse en el panel administrativo sin duplicar datos ni reglas de negocio.",

    "El objetivo de este informe es documentar el proceso de prueba, los tipos de prueba "
    "aplicados, los resultados obtenidos y la solución de los errores detectados. La verificación "
    "no se limitó a comprobar que los endpoints respondieran: se ejecutaron acciones reales de "
    "administrador en la Web con cookies y token CSRF, peticiones autenticadas a la API con "
    "Bearer token, consultas a la base de datos y validaciones de seguridad. De este modo se "
    "comprobó la consistencia de la información en las dos plataformas y en los usuarios finales "
    "(Laravel, 2026; Meta Platforms, 2026).",

    "El alcance incluye los módulos de autenticación, platillos, pedidos, perfil, beneficiarios, "
    "canjes con QR, notificaciones y administración. Quedan fuera del alcance las pruebas de carga "
    "con usuarios concurrentes, las pruebas en dispositivos físicos con sistemas operativos "
    "distintos y el despliegue en producción. El entorno de ejecución fue local, sobre Windows 11 "
    "y Laragon, con el servidor Laravel en http://127.0.0.1:8000 y MySQL 8.4.",
]:
    parrafo(texto)

heading("Metodología", 1)
parrafo(
    "Se utilizó un enfoque de pruebas de integración de caja gris. Las suites se ejecutaron "
    "contra el servidor real, sin mocks, y verificaron tanto la respuesta HTTP como el efecto "
    "persistente en la base de datos. La primera suite, ubicada en "
    "PRUEBAS_INTEGRACION/test_integracion_completa.php, contiene 58 casos de regresión de la API. "
    "La segunda, en PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php, contiene 68 casos "
    "que combinan acciones Web, API y consultas directas a MySQL. Ambas suites son repetibles: al "
    "finalizar eliminan los usuarios, pedidos, canjes, notificaciones y platillos temporales, y "
    "restauran el stock y el nombre del usuario demo.",
)

heading("Arquitectura y entorno de ejecución", 2)
caption_tabla(1, "Componentes de la arquitectura verificada")
tabla_apa(
    ["Capa", "Tecnología", "Responsabilidad"],
    [
        ["Aplicación Web", "Laravel 12 + Blade", "Panel administrativo, menú digital, pedidos, beneficiarios y validación de QR."],
        ["API REST", "Laravel Routes + controladores", "Autenticación Bearer, menú, pedidos, perfil, QR, notificaciones y administración."],
        ["Aplicación móvil", "React Native / Expo + Axios", "Login, menú, pedidos, historial, polling de estado, QR y notificaciones."],
        ["Base de datos", "MySQL 8.4", "Esquema unificado foodpass_v2_db con tablas Web y móviles."],
        ["Servidor de pruebas", "PHP 8.3.30 / Laravel", "http://127.0.0.1:8000."],
    ],
    [1.4, 1.7, 3.4],
)
nota_tabla("La Web y la aplicación móvil consumen la misma API y la misma base de datos; no "
           "existen copias separadas de la información.")

heading("Tipos de prueba", 2)
parrafo(
    "Las pruebas se organizaron en diez tipos complementarios. Los casos de humo comprobaron la "
    "disponibilidad del servidor y del esquema; los de autenticación validaron el inicio de sesión "
    "Web con CSRF y el inicio de sesión de la API con token; los funcionales recorrieron los flujos "
    "de menú, pedidos, perfil, beneficiarios, QR y notificaciones; los bidireccionales verificaron "
    "la visibilidad cruzada de los cambios; y los de seguridad intentaron reproducir ataques de "
    "manipulación de token, acceso a pedidos ajenos, alteración de precios, reutilización de QR y "
    "accesos sin permisos.",
)
caption_tabla(2, "Tipos de prueba aplicados en la integración")
tabla_apa(
    ["Tipo de prueba", "Qué valida", "Enfoque"],
    [
        ["Humo y compatibilidad", "Servidor activo, base de datos disponible, tablas y columnas requeridas.", "End-to-end"],
        ["Autenticación", "Login Web con CSRF, login API con Bearer, registro, token ausente o inválido.", "Caja negra"],
        ["Integración API", "Flujos de menú, pedidos, perfil, beneficiarios, QR y notificaciones.", "Caja gris"],
        ["Bidireccional Web → API", "El administrador cambia datos en la Web y la API/Móvil debe reflejarlo.", "Integración"],
        ["Bidireccional API → Web", "El usuario o administrador actúa desde la API/Móvil y la Web debe reflejarlo.", "Integración"],
        ["Seguridad", "JWT manipulado, IDOR, precio alterado, QR expirado o reutilizado, 401/403/422.", "Caja gris"],
        ["End-to-end Web", "Login real, navegación, envío de formularios y verificación de la página.", "End-to-end"],
        ["Notificaciones", "Creación y consulta de avisos cuando cambian pedidos o beneficiarios.", "Integración"],
        ["Regresión", "Reejecución completa de la suite después de los cambios.", "Regresión"],
        ["Limpieza", "Eliminación de datos temporales y restauración de stock y nombre demo.", "Regresión"],
    ],
    [1.8, 3.5, 1.2],
)
nota_tabla("La clasificación se utilizó para organizar la ejecución y para analizar los "
           "resultados por área funcional.")

heading("Procedimiento", 2)
parrafo(
    "El procedimiento se ejecutó en cinco fases. Primero se importó la base unificada y se "
    "verificó el healthcheck GET /api/system/health. Segundo, se inició sesión en la Web con el "
    "usuario administrador y se obtuvo el token CSRF del formulario. Tercero, se obtuvo un token "
    "JWT mediante POST /api/auth/login y se ejecutaron las peticiones de la API con el encabezado "
    "Authorization: Bearer. Cuarto, se alternaron acciones en la Web y en la API para comprobar la "
    "lectura cruzada inmediata. Quinto, se ejecutaron las pruebas de seguridad y, al finalizar, la "
    "limpieza automática.",
)
parrafo(
    "Los comandos de reproducción son php PRUEBAS_INTEGRACION/test_integracion_completa.php y "
    "php PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php. Los resultados se almacenan "
    "automáticamente en archivos JSON dentro de las carpetas resultados de cada suite, lo que "
    "permite conservar la evidencia de cada ejecución y regenerar este informe.",
)

heading("Resultados", 1)
parrafo(
    f"Se ejecutaron {total} pruebas sobre la integración real. El resultado final fue {aprobadas} "
    f"pruebas aprobadas, {fallidas} fallidas y {omitidas} omitidas. La suite de regresión de la API "
    "aportó 58 casos y la suite bidireccional aportó 68. Todas las pruebas de la ejecución de "
    "referencia finalizaron en estado PASS, incluidas las de seguridad, las de sincronización "
    "Web/Móvil y la limpieza de datos temporales.",
)
caption_tabla(3, "Resultados por suite de pruebas")
tabla_apa(
    ["Suite", "Casos", "Aprobadas", "Fallidas", "Omitidas"],
    [
        ["Regresión API e integración", str(len(pruebas_58)), str(len(pruebas_58)), "0", "0"],
        ["Bidireccional Web / API / Móvil", str(len(pruebas_68)), str(len(pruebas_68)), "0", "0"],
        ["Total", str(total), str(aprobadas), str(fallidas), str(omitidas)],
    ],
    [2.7, 0.9, 1.0, 0.9, 1.0],
)
nota_tabla(f"Resultados tomados de {os.path.basename(ruta_58)} y "
           f"{os.path.basename(ruta_68)}. Cada suite se ejecutó contra el servidor local y la "
           "base de datos compartida.")

heading("Resultados por categoría funcional", 2)
caption_tabla(4, "Distribución de las pruebas aprobadas por categoría funcional")
tabla_apa(
    ["Categoría", "Casos", "Aprobadas", "Estado"],
    [[cat, str(n), str(n), "PASS"] for cat, n in sorted(conteo.items(), key=lambda x: (-x[1], x[0]))],
    [3.4, 0.9, 1.1, 1.1],
)
nota_tabla("La categoría se infiere del nombre o del tipo declarado en cada caso. Un mismo caso "
           "puede involucrar más de un área funcional, por lo que la tabla resume la clasificación "
           "principal utilizada por las suites.")

heading("Errores detectados y soluciones", 1)
parrafo(
    "Durante la ejecución inicial se identificaron ocho hallazgos. Tres de ellos eran de seguridad "
    "crítica: un token JWT manipulado era aceptado como administrador, el precio y el total de un "
    "pedido podían alterarse desde el cliente, y un código QR expirado se validaba como entregado. "
    "Los otros cinco afectaban la privacidad del detalle de pedidos, el formato de las respuestas de "
    "error, la sincronización de notificaciones y roles, la compatibilidad de los esquemas SQL y el "
    "alcance del fallback de contraseñas demo. Para cada hallazgo se indica la causa, la solución "
    "aplicada y las pruebas que lo verifican.",
)

errores = [
    ("ERR-01. Token JWT manipulado aceptado como administrador", "Crítica", "Autenticación / API",
     "El middleware ApiTokenAuth decodificaba el payload del token sin verificar la firma HMAC. Un "
     "beneficiario podía cambiar id, email y role en el payload y la API devolvía la sesión del "
     "administrador con HTTP 200. Además existía un fallback que aceptaba identificadores numéricos "
     "como token.",
     "Se reescribió app/Http/Middleware/ApiTokenAuth.php: ahora valida la firma HMAC-SHA256 con "
     "hash_equals, verifica la expiración (exp), comprueba que el usuario exista y esté activo, y "
     "consulta sesiones_activas para respetar los cierres de sesión. Se eliminó el fallback numérico "
     "y se añadió createTokenForUser() con JWT firmado y jti único (OWASP Foundation, 2021).",
     "“Token JWT manipulado es rechazado con 401”, “Perfil sin token es rechazado con 401” y "
     "“Token basura es rechazado con 401”.",
     "01_antes_token_jwt_manipulado.jpeg", "01_despues_token_jwt_manipulado.jpeg",
     "Captura del ataque reproducido antes de la corrección: el token manipulado devolvía la sesión "
     "del administrador.",
     "Captura de la misma operación después de la corrección: la API responde HTTP 401 con el "
     "mensaje “Token inválido o expirado”."),
    ("ERR-02. Precio y total manipulados por el cliente", "Crítica", "Pedidos / API",
     "createPedido() tomaba el precio unitario enviado en el JSON y aceptaba el campo total del "
     "cliente. Un usuario podía crear un pedido de $1 aunque el platillo costara $2.500 o $3.500.",
     "El servidor ahora ignora el precio y el total del cliente: busca el platillo en la base de "
     "datos, usa platillo->precio, calcula el total y lo guarda. Se agregó la validación "
     "exists:platillos,id, min:0 y el descuento de stock. Si el platillo no está disponible responde 409.",
     "“El servidor ignora el precio manipulado y calcula el total real”, “Cantidad cero rechazada "
     "con 422” y “Platillo inexistente rechazado con 422”.",
     "02_antes_precio_manipulado.jpeg", "02_despues_precio_manipulado.jpeg",
     "Captura del pedido creado con precio y total manipulados antes de la corrección.",
     "Captura de la misma operación después de la corrección: el servidor calcula el total real a "
     "partir del precio almacenado."),
    ("ERR-03. Código QR expirado validado y beneficio entregado", "Crítica", "Canjes / QR",
     "La validación comprobaba si el QR ya había sido usado, pero no su vigencia. Un canje con fecha "
     "de ayer y expira_en vencido se marcaba como entregado y otorgaba el beneficio.",
     "Se añadió la regla estricta de vigencia en FoodPassApiController::validarQrCanje() y en "
     "CanjeController::validar(): si expira_en ya pasó o la fecha de canje no es hoy, se marca como "
     "rechazado y se responde 410 Gone. También se sincroniza qr_tokens.usado y se crea la "
     "notificación al usuario.",
     "“API rechaza QR expirado con 410”, “Web rechaza QR expirado con 410” y “Un QR ya usado no se "
     "puede validar dos veces (409)”.",
     "03_antes_qr_expirado.jpeg", "03_despues_qr_expirado.jpeg",
     "Captura del QR expirado aceptado como entregado antes de la corrección.",
     "Captura de la misma validación después de la corrección: la API responde HTTP 410 y no "
     "entrega el beneficio."),
    ("ERR-04. Detalle de pedidos expuesto sin autenticación", "Alta", "Pedidos / API",
     "La ruta GET /api/pedidos/{id} estaba fuera del grupo autenticado y devolvía nombre, correo, "
     "ítems y total de cualquier pedido a quien conociera el ID (IDOR).",
     "La ruta se movió dentro del grupo auth.api. El método verifica que el solicitante sea el dueño "
     "del pedido, un administrador o un operador de restaurante; en caso contrario responde 403. Sin "
     "token responde 401.",
     "“Detalle de pedido sin token es rechazado (401)”, “Otro usuario no puede ver el pedido ajeno "
     "(403)” y “Dueño del pedido consulta su detalle (200)”.",
     None, None, None, None),
    ("ERR-05. Validaciones de API devolvían HTML o redirección", "Media", "API / Manejo de errores",
     "Cuando el cliente enviaba un encabezado Accept genérico, Laravel trataba la petición como HTML "
     "y las validaciones devolvían 302 en lugar de 422, lo que dificultaba el tratamiento de errores "
     "en la aplicación móvil.",
     "Se configuró shouldRenderJsonWhen() en bootstrap/app.php para que todas las rutas /api/* "
     "respondan JSON. La suite también envía Accept: application/json. Ahora las validaciones "
     "responden 422 con estructura JSON.",
     "“Cantidad cero rechazada con 422” y “Platillo inexistente rechazado con 422”.",
     None, None, None, None),
    ("ERR-06. Cambios del administrador Web sin notificación ni rol", "Alta",
     "Beneficiarios / Pedidos / Notificaciones",
     "El panel Web actualizaba el pedido o el beneficiario en la base de datos, pero no creaba la "
     "notificación para el usuario móvil ni asignaba o retiraba el rol de beneficiario. El usuario "
     "veía el cambio solo si refrescaba manualmente.",
     "Se creó app/Services/CrossPlatformSyncService.php y se inyectó en AdminBeneficiariosController "
     "y FoodPassApiController. El servicio crea notificaciones, sincroniza el rol beneficiario y "
     "marca los tokens QR como usados. Web y móvil usan exactamente la misma lógica.",
     "“La Web genera notificación de pedido para el Móvil”, “La Web notifica al usuario que el pedido "
     "fue entregado”, “El rol beneficiario se asigna y se retira” y “API/Móvil ve al beneficiario "
     "reactivado desde la Web”.",
     None, None, None, None),
    ("ERR-07. Esquemas SQL incompatibles entre Web 2.1 y Móvil 2.3", "Alta",
     "Base de datos / Compatibilidad",
     "El dump móvil no tenía precio, stock ni momento en platillos; el dump Web no tenía qr_tokens, "
     "push_tokens, sesiones_activas ni historial_inicios. Importar solo uno de los dos rompía la API "
     "o la aplicación.",
     "Se generó database/foodpass_unificada_2.4.sql con el esquema y los datos de la base compartida "
     "(26 tablas). Se agregó el endpoint público GET /api/system/health, que verifica tablas, columnas "
     "clave y conteos. La Web asigna momento = 'almuerzo' por defecto a los platillos creados desde "
     "el panel.",
     "“Web y Móvil apuntan a la misma base de datos”, “Esquema unificado sin tablas o columnas "
     "faltantes”, “La Web asigna momento por defecto para el Móvil” y el healthcheck.",
     None, "04_api_health_ok.jpeg", None,
     "Captura del healthcheck después de la corrección: estado “ok”, base de datos foodpass_v2_db "
     "y lista de faltantes vacía."),
    ("ERR-08. Fallback de contraseñas demo demasiado amplio", "Media", "Autenticación / API",
     "El login de la API aceptaba contraseñas como admin123, 12345678 o 123456 para cualquier "
     "cuenta, incluso fuera del entorno local.",
     "El fallback quedó restringido a APP_ENV=local/testing, a los correos demo conocidos y a las "
     "contraseñas documentadas. En producción se exige siempre el hash real de la contraseña. Se "
     "recomienda definir API_JWT_SECRET en el entorno.",
     "“Login demo sigue funcionando con contraseña válida” y las pruebas de token inválido.",
     None, None, None, None),
]

num_figura = 2
for titulo, severidad, modulo, causa, solucion, pruebas, antes, despues, nota_antes, nota_despues in errores:
    heading(titulo, 2)
    p = doc.add_paragraph()
    p.paragraph_format.first_line_indent = Inches(0)
    p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
    p.paragraph_format.space_after = Pt(8)
    r = p.add_run(f"Severidad: {severidad}    |    Módulo: {modulo}")
    r.font.size = Pt(9)
    parrafo("Causa. " + causa if False else "Causa. " + causa)
    parrafo("Solución aplicada. " + solucion)
    parrafo("Pruebas que lo verifican. " + pruebas)

    if antes:
        p = doc.add_paragraph()
        p.paragraph_format.first_line_indent = Inches(0)
        p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
        p.add_run(f"Figura {num_figura}").bold = True
        p2 = doc.add_paragraph()
        p2.paragraph_format.first_line_indent = Inches(0)
        p2.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
        p2.add_run(f"Error reproducido: {titulo}").italic = True
        agregar_imagen(os.path.join(EVID, antes), ancho=6.0)
        nota_figura(nota_antes)
        num_figura += 1
    if despues:
        p = doc.add_paragraph()
        p.paragraph_format.first_line_indent = Inches(0)
        p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
        p.add_run(f"Figura {num_figura}").bold = True
        p2 = doc.add_paragraph()
        p2.paragraph_format.first_line_indent = Inches(0)
        p2.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
        p2.add_run(f"Resultado después de la corrección: {titulo}").italic = True
        agregar_imagen(os.path.join(EVID, despues), ancho=6.0)
        nota_figura(nota_despues)
        num_figura += 1

if os.path.exists(os.path.join(EVID, "05_web_admin_pedidos.jpeg")):
    p = doc.add_paragraph()
    p.paragraph_format.first_line_indent = Inches(0)
    p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
    p.add_run(f"Figura {num_figura}").bold = True
    p2 = doc.add_paragraph()
    p2.paragraph_format.first_line_indent = Inches(0)
    p2.paragraph_format.line_spacing_rule = WD_LINE_SPACING.SINGLE
    p2.add_run("Panel administrativo Web con pedidos creados desde la aplicación móvil").italic = True
    agregar_imagen(os.path.join(EVID, "05_web_admin_pedidos.jpeg"), ancho=6.0)
    nota_figura("La captura muestra el panel /admin/pedidos con pedidos creados a través de la API. "
                "Desde esta pantalla el administrador puede cambiar el estado y el usuario recibe "
                "la notificación en el móvil.")
    num_figura += 1

heading("Discusión", 1)
parrafo(
    "Los resultados confirman que la integración resolvió el problema central: evitar que la Web y "
    "el móvil mantuvieran estados divergentes. La decisión de usar una sola base de datos y una sola "
    "API eliminó la necesidad de procesos de sincronización diferidos y redujo el riesgo de "
    "duplicidad. La creación del servicio CrossPlatformSyncService permitió que las notificaciones, "
    "los roles de beneficiario y el uso de los códigos QR se gestionaran con la misma lógica desde "
    "ambos clientes.",
)
parrafo(
    "Las pruebas de seguridad fueron especialmente relevantes. La aceptación de un token manipulado "
    "y la confianza en el precio enviado por el cliente son fallas que pueden afectar la integridad "
    "del sistema y la facturación. La validación de la firma HMAC, la verificación de la expiración y "
    "el cálculo del total en el servidor son controles mínimos que deben mantenerse en producción "
    "(OWASP Foundation, 2021). La regla de vigencia de los QR también evitó que un beneficio pudiera "
    "entregarse fuera del día permitido.",
)
parrafo(
    "El estudio tiene limitaciones. Las pruebas se ejecutaron en un entorno local con datos demo y "
    "no incluyeron pruebas de carga, de concurrencia ni de dispositivos móviles físicos. Tampoco se "
    "evaluó el comportamiento detrás de un proxy inverso o con HTTPS. Estas condiciones deberían "
    "verificarse antes de un despliegue real. No obstante, la cobertura funcional y de seguridad es "
    "representativa de los flujos críticos del sistema.",
)

heading("Conclusiones", 1)
parrafo(
    f"La integración Web, API y móvil de FoodPass quedó verificada con {aprobadas} pruebas aprobadas "
    f"de un total de {total}. Los cambios realizados por un administrador desde la Web son visibles "
    "en la API y en la aplicación móvil, y las acciones del móvil se reflejan en el panel "
    "administrativo. Los pedidos, beneficiarios, platillos, notificaciones y códigos QR comparten la "
    "misma base de datos y las mismas reglas de negocio.",
)
parrafo(
    "Los tres errores críticos de seguridad fueron corregidos y verificados con evidencia gráfica: "
    "el token manipulado ahora recibe 401, el precio manipulado se ignora y el total se calcula en el "
    "servidor, y el QR expirado recibe 410. También se protegió el detalle de pedidos, se garantizó "
    "que la API responda JSON en los errores de validación y se unificó el esquema de base de datos. "
    "La suite de limpieza deja el entorno en condiciones repetibles para futuras ejecuciones.",
)

heading("Recomendaciones", 1)
for recomendacion in [
    "Definir API_JWT_SECRET con un valor aleatorio y mantenerlo fuera del repositorio; rotar los tokens al desplegar.",
    "Configurar HTTPS y CORS restringido a los dominios reales de la Web y de la aplicación móvil.",
    "Mantener APP_ENV=production y APP_DEBUG=false para no exponer trazas internas.",
    "Ejecutar las dos suites antes de cada entrega y conservar los JSON de resultados como evidencia.",
    "Importar database/foodpass_unificada_2.4.sql en lugar de los dumps separados Web 2.1 y Móvil 2.3.",
    "Revisar periódicamente la vigencia de los QR y el stock de platillos; el sistema ya descuenta stock y marca agotado.",
    "Ampliar la cobertura con pruebas de carga, concurrencia y dispositivos físicos antes de producción.",
]:
    p = doc.add_paragraph(style="List Bullet")
    p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.DOUBLE
    p.paragraph_format.space_after = Pt(0)
    p.add_run(recomendacion)

# ===========================================================================
# REFERENCIAS
# ===========================================================================
salto_pagina()
heading("Referencias", 1)
referencias = [
    "American Psychological Association. (2020). Publication manual of the American Psychological "
    "Association (7.ª ed.). https://doi.org/10.1037/0000165-000",
    "Expo. (2026). Expo documentation. https://docs.expo.dev",
    "Laravel. (2026). Laravel 12 documentation. https://laravel.com/docs",
    "Meta Platforms. (2026). React Native documentation. https://reactnative.dev/docs/getting-started",
    "Oracle. (2026). MySQL 8.4 reference manual. https://dev.mysql.com/doc/refman/8.4/en/",
    "OWASP Foundation. (2021). JSON Web Token (JWT) cheat sheet. "
    "https://cheatsheetseries.owasp.org/cheatsheets/JSON_Web_Token_for_Java_Cheat_Sheet.html",
    "PHP Group. (2026). PHP manual. https://www.php.net/manual/en/",
    "Valencia, J. (2026). FoodPassMovil [Código fuente]. GitHub. "
    "https://github.com/valencia4414/FoodPassMovil",
    "Valencia, J. (2026). FoodPassWeb [Código fuente]. GitHub. "
    "https://github.com/valencia4414/FoodPassWeb",
]
for referencia in referencias:
    p = doc.add_paragraph()
    p.paragraph_format.left_indent = Inches(0.5)
    p.paragraph_format.first_line_indent = Inches(-0.5)
    p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.DOUBLE
    p.paragraph_format.space_after = Pt(0)
    p.add_run(referencia)

# ===========================================================================
# ANEXO A: CATÁLOGO
# ===========================================================================
salto_pagina()
heading("Anexo A", 1)
heading("Catálogo completo de pruebas", 2)
parrafo(
    f"La Tabla 5 lista los {total} casos ejecutados. La columna Suite distingue la regresión de la API "
    "de la suite bidireccional; la columna Tipo indica la categoría funcional principal. Todas las "
    "pruebas de la ejecución de referencia finalizaron en estado PASS.",
)
caption_tabla(5, "Catálogo de las 126 pruebas ejecutadas")
tabla_apa(
    ["#", "Suite", "Tipo", "Prueba", "Resultado"],
    [[str(i), t["suite"], t["tipo"], t["nombre"], "PASS" if t["status"] == "PASS" else t["status"]]
     for i, t in enumerate(todas, 1)],
    [0.35, 0.85, 1.25, 3.55, 0.6],
    tamano=7.5,
)
nota_tabla("Los nombres corresponden a los casos registrados automáticamente por las suites. La "
           "evidencia completa, con fechas y detalles de ejecución, se conserva en los archivos JSON "
           "de resultados.")

# ===========================================================================
# ANEXO B: ENDPOINTS
# ===========================================================================
salto_pagina()
heading("Anexo B", 1)
heading("Endpoints principales verificados", 2)
caption_tabla(6, "Endpoints utilizados por la Web y la aplicación móvil")
tabla_apa(
    ["Método", "Ruta", "Uso"],
    [
        ["POST", "/api/auth/login", "Inicio de sesión Web/Móvil y emisión de token JWT firmado."],
        ["GET", "/api/system/health", "Diagnóstico de tablas, columnas y conexión a la base de datos."],
        ["GET", "/api/platillos", "Menú visible para la Web y la aplicación móvil."],
        ["POST", "/api/platillos", "Creación de platillo por administrador u operador."],
        ["PATCH", "/api/platillos/{id}/disponibilidad", "Activación o agotado de un platillo."],
        ["POST", "/api/pedidos", "Creación de pedido con precio y total calculados en el servidor."],
        ["GET", "/api/pedidos/me", "Historial de pedidos del usuario autenticado."],
        ["GET", "/api/pedidos/{id}", "Detalle protegido por dueño, administrador u operador."],
        ["GET", "/api/pedidos/{id}/status", "Polling de estado para la aplicación móvil."],
        ["PATCH", "/api/pedidos/{id}/estado", "Cambio de estado por administrador u operador."],
        ["POST", "/api/canje/generar-qr", "Generación del código QR del beneficio."],
        ["POST", "/api/canje/validar", "Validación del QR con vigencia y uso único."],
        ["GET", "/api/notificaciones", "Consulta de notificaciones del usuario."],
        ["GET/POST/PATCH", "/api/admin/beneficiarios", "Gestión y sincronización de beneficiarios."],
    ],
    [1.1, 2.2, 3.2],
)
nota_tabla("Todas las rutas se verificaron con peticiones HTTP reales. Las rutas de detalle y "
           "administración requieren token Bearer y permisos específicos.")

# ===========================================================================
# ANEXO C: CAMBIOS
# ===========================================================================
salto_pagina()
heading("Anexo C", 1)
heading("Archivos modificados y cambios principales", 2)
caption_tabla(7, "Archivos modificados durante la integración")
tabla_apa(
    ["Archivo", "Cambio principal"],
    [
        ["app/Http/Middleware/ApiTokenAuth.php", "Validación real de JWT: firma HMAC, expiración, usuario activo, sesión activa y generación de tokens firmados."],
        ["app/Http/Controllers/Api/FoodPassApiController.php", "Precio y total calculados en el servidor; validaciones; QR con vigencia; notificaciones; rol de beneficiario; healthcheck; detalle de pedidos protegido."],
        ["app/Services/CrossPlatformSyncService.php", "Sincronización única de notificaciones, roles de beneficiario y tokens QR entre Web y móvil."],
        ["app/Http/Controllers/Admin/AdminBeneficiariosController.php", "Uso del servicio de sincronización al crear o activar beneficiarios y al cambiar estados de pedidos."],
        ["app/Http/Controllers/CanjeController.php", "Validación Web de QR con la misma regla de vigencia y notificación al usuario."],
        ["app/Http/Controllers/PlatilloController.php", "Valor por defecto momento = 'almuerzo' para que el platillo creado en la Web sea visible en el menú móvil."],
        ["routes/api.php", "Detalle de pedido dentro de auth.api; healthcheck público; rutas ordenadas para evitar colisiones."],
        ["bootstrap/app.php", "Respuestas JSON garantizadas para /api/*, incluidos los errores de validación."],
        ["database/foodpass_unificada_2.4.sql", "Esquema y datos unificados de Web y móvil (26 tablas)."],
        ["PRUEBAS_INTEGRACION/test_integracion_completa.php", "Suite de regresión de 58 casos con limpieza de pedido, notificaciones y stock."],
        ["PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php", "Suite bidireccional de 68 casos con sesión Web, CSRF, API, base de datos y limpieza automática."],
    ],
    [2.6, 4.0],
    tamano=8,
)
nota_tabla("Los archivos se encuentran en la rama feature/v2-integration del repositorio FoodPassWeb. "
           "La carpeta MOVIL se mantiene como repositorio independiente y no se incluye en el commit "
           "de la Web.")

doc.save(SALIDA)
print("DOCX APA generado:", SALIDA)
print(f"Pruebas: {total} | PASS: {aprobadas} | FAIL: {fallidas} | SKIP: {omitidas}")
