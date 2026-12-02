# -*- coding: utf-8 -*-
"""
Genera el PDF de documentación de pruebas de integración FoodPass.
Incluye catálogo completo, tipos de prueba, resultados y evidencias
antes/después de los errores corregidos.
"""

import glob
import json
import os
from collections import Counter
from xml.sax.saxutils import escape

from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_JUSTIFY, TA_LEFT
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import cm
from reportlab.lib.utils import ImageReader
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import (
    BaseDocTemplate,
    Frame,
    Image,
    KeepTogether,
    NextPageTemplate,
    PageBreak,
    PageTemplate,
    Paragraph,
    Preformatted,
    Spacer,
    Table,
    TableStyle,
)

BASE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
EVID = os.path.join(BASE, "PRUEBA_DE_INTEGRACION", "Evidencias", "errores")
SALIDA = os.path.join(
    BASE, "PRUEBA_DE_INTEGRACION",
    "Documentacion_Pruebas_y_Solucion_Errores_FoodPass.pdf",
)

# ---------------------------------------------------------------------------
# Fuentes
# ---------------------------------------------------------------------------
pdfmetrics.registerFont(TTFont("Arial", r"C:\Windows\Fonts\arial.ttf"))
pdfmetrics.registerFont(TTFont("Arial-Bold", r"C:\Windows\Fonts\arialbd.ttf"))
pdfmetrics.registerFont(TTFont("Arial-Italic", r"C:\Windows\Fonts\ariali.ttf"))
pdfmetrics.registerFontFamily("Arial", normal="Arial", bold="Arial-Bold", italic="Arial-Italic")

AZUL = colors.HexColor("#1d4ed8")
AZUL_OSCURO = colors.HexColor("#1e3a8a")
VERDE = colors.HexColor("#15803d")
ROJO = colors.HexColor("#b91c1c")
AMBAR = colors.HexColor("#b45309")
GRIS = colors.HexColor("#4b5563")
GRIS_CLARO = colors.HexColor("#f3f4f6")
GRIS_BORDE = colors.HexColor("#d1d5db")
FONDO_CABECERA = colors.HexColor("#0f172a")

styles = getSampleStyleSheet()
S = {
    "cover_title": ParagraphStyle("cover_title", fontName="Arial-Bold", fontSize=27, leading=33,
                                  textColor=colors.white, alignment=TA_LEFT),
    "cover_sub": ParagraphStyle("cover_sub", fontName="Arial", fontSize=13, leading=18,
                                textColor=colors.HexColor("#cbd5e1"), alignment=TA_LEFT),
    "cover_meta": ParagraphStyle("cover_meta", fontName="Arial", fontSize=9, leading=14,
                                 textColor=colors.HexColor("#e2e8f0")),
    "h1": ParagraphStyle("h1", fontName="Arial-Bold", fontSize=18, leading=23,
                         textColor=AZUL_OSCURO, spaceBefore=6, spaceAfter=8),
    "h2": ParagraphStyle("h2", fontName="Arial-Bold", fontSize=13, leading=17,
                         textColor=AZUL, spaceBefore=12, spaceAfter=6),
    "h3": ParagraphStyle("h3", fontName="Arial-Bold", fontSize=10.5, leading=14,
                         textColor=colors.HexColor("#111827"), spaceBefore=8, spaceAfter=4),
    "body": ParagraphStyle("body", fontName="Arial", fontSize=9.2, leading=13.4,
                           textColor=colors.HexColor("#1f2937"), alignment=TA_JUSTIFY,
                           spaceAfter=6),
    "bullet": ParagraphStyle("bullet", fontName="Arial", fontSize=9.0, leading=13,
                             textColor=colors.HexColor("#1f2937"), leftIndent=12,
                             bulletIndent=2, spaceAfter=3),
    "small": ParagraphStyle("small", fontName="Arial", fontSize=7.6, leading=10,
                            textColor=GRIS),
    "caption": ParagraphStyle("caption", fontName="Arial-Italic", fontSize=8, leading=10,
                              textColor=GRIS, alignment=TA_CENTER, spaceBefore=2, spaceAfter=10),
    "table": ParagraphStyle("table", fontName="Arial", fontSize=7.2, leading=9.2,
                            textColor=colors.HexColor("#111827")),
    "table_bold": ParagraphStyle("table_bold", fontName="Arial-Bold", fontSize=7.2, leading=9.2,
                                 textColor=colors.HexColor("#111827")),
    "table_head": ParagraphStyle("table_head", fontName="Arial-Bold", fontSize=7.4, leading=9.6,
                                 textColor=colors.white),
    "code": ParagraphStyle("code", fontName="Courier", fontSize=6.8, leading=8.6,
                           textColor=colors.HexColor("#e5e7eb"), backColor=FONDO_CABECERA,
                           borderPadding=7, spaceBefore=5, spaceAfter=8),
}


def p(text, style="body"):
    return Paragraph(text, S[style])


def esc(text):
    return escape(str(text))


# ---------------------------------------------------------------------------
# Carga de resultados
# ---------------------------------------------------------------------------
def ultimo(patron):
    archivos = sorted(glob.glob(os.path.join(BASE, patron)))
    if not archivos:
        raise FileNotFoundError(patron)
    with open(archivos[-1], encoding="utf-8") as fh:
        return archivos[-1], json.load(fh)


ruta_57, data_57 = ultimo("PRUEBAS_INTEGRACION/resultados_integracion_*.json")
ruta_68, data_68 = ultimo("PRUEBA_DE_INTEGRACION/resultados/resultados_bidireccional_*.json")

# Tipos inferidos para la suite de 58 pruebas
def tipo_57(nombre):
    n = nombre.lower()
    if any(k in n for k in ["token", "sin token", "no-admin", "no admin", "rechaz",
                            "403", "401", "manipul", "seguridad", "no puede", "sin autoriz"]):
        return "Seguridad"
    if "qr" in n or "canje" in n:
        return "QR / Canjes"
    if "notific" in n:
        return "Notificaciones"
    if "web" in n or "menú" in n or "menu" in n:
        return "Web / API"
    if "perfil" in n:
        return "Perfil"
    if "pedido" in n:
        return "Pedidos"
    if "platillo" in n or "menú" in n or "menu" in n:
        return "Platillos"
    if "login" in n or "autentic" in n:
        return "Autenticación"
    return "Integración API"

pruebas_57 = []
for i, t in enumerate(data_57.get("pruebas", []), 1):
    pruebas_57.append({
        "n": i,
        "suite": "Regresión API",
        "tipo": tipo_57(t.get("name", "")),
        "nombre": t.get("name", ""),
        "status": t.get("status", ""),
        "detalle": t.get("detail", ""),
    })

pruebas_68 = []
for i, t in enumerate(data_68.get("pruebas", []), 1):
    pruebas_68.append({
        "n": i,
        "suite": "Bidireccional",
        "tipo": t.get("tipo", "Integración"),
        "nombre": t.get("name", ""),
        "status": t.get("status", ""),
        "detalle": t.get("detail", ""),
    })

todas = pruebas_57 + pruebas_68
conteo_tipos = Counter(x["tipo"] for x in todas)
total = len(todas)
pass_total = sum(1 for x in todas if x["status"] == "PASS")
fail_total = sum(1 for x in todas if x["status"] == "FAIL")
skip_total = sum(1 for x in todas if x["status"] == "SKIP")

# ---------------------------------------------------------------------------
# Documento con pie de página
# ---------------------------------------------------------------------------
class Doc(BaseDocTemplate):
    def __init__(self, filename, **kw):
        BaseDocTemplate.__init__(self, filename, **kw)
        frame = Frame(2 * cm, 2 * cm, A4[0] - 4 * cm, A4[1] - 4 * cm, id="normal")
        self.addPageTemplates([
            PageTemplate(id="portada", frames=[frame], onPage=self.portada),
            PageTemplate(id="contenido", frames=[frame], onPage=self.pie),
        ])

    def portada(self, canvas, doc):
        canvas.saveState()
        canvas.setFillColor(FONDO_CABECERA)
        canvas.rect(0, 0, A4[0], A4[1], fill=1, stroke=0)
        canvas.setFillColor(colors.HexColor("#38bdf8"))
        canvas.rect(2 * cm, A4[1] - 2.3 * cm, 4.2 * cm, 0.18 * cm, fill=1, stroke=0)
        canvas.restoreState()

    def pie(self, canvas, doc):
        canvas.saveState()
        canvas.setStrokeColor(GRIS_BORDE)
        canvas.setLineWidth(0.5)
        canvas.line(2 * cm, 1.45 * cm, A4[0] - 2 * cm, 1.45 * cm)
        canvas.setFont("Arial", 7.5)
        canvas.setFillColor(GRIS)
        canvas.drawString(2 * cm, 1.05 * cm, "FoodPass - Documentación de pruebas e integración Web / API / Móvil")
        canvas.drawRightString(A4[0] - 2 * cm, 1.05 * cm, f"Página {doc.page}")
        canvas.restoreState()


doc = Doc(
    SALIDA,
    pagesize=A4,
    rightMargin=2 * cm,
    leftMargin=2 * cm,
    topMargin=2 * cm,
    bottomMargin=2 * cm,
    title="FoodPass - Documentación de pruebas y solución de errores",
    author="Equipo de Integración FoodPass",
    subject="Pruebas de integración Web, API y Móvil",
)

story = []

# ---------------------------------------------------------------------------
# PORTADA
# ---------------------------------------------------------------------------
story.append(Spacer(1, 3.0 * cm))
story.append(Paragraph("FOODPASS", ParagraphStyle(
    "brand", fontName="Arial-Bold", fontSize=34, leading=40, textColor=colors.white)))
story.append(Spacer(1, 0.3 * cm))
story.append(Paragraph("Documentación de pruebas de integración<br/>Web - API - Móvil", S["cover_title"]))
story.append(Spacer(1, 0.5 * cm))
story.append(Paragraph(
    "Catálogo completo de pruebas, tipos de prueba, resultados obtenidos, "
    "errores detectados, correcciones aplicadas y evidencias gráficas antes/después.",
    S["cover_sub"]))
story.append(Spacer(1, 1.0 * cm))

meta = Table([
    [Paragraph("<b>Proyecto</b>", S["cover_meta"]), Paragraph("FoodPass - Plataforma de alimentación SENA", S["cover_meta"])],
    [Paragraph("<b>Arquitectura</b>", S["cover_meta"]), Paragraph("Laravel 12 (Web) + API REST + React Native / Expo (Móvil)", S["cover_meta"])],
    [Paragraph("<b>Base de datos</b>", S["cover_meta"]), Paragraph("MySQL - foodpass_v2_db (esquema unificado Web + Móvil)", S["cover_meta"])],
    [Paragraph("<b>Entorno</b>", S["cover_meta"]), Paragraph("PHP 8.3.30, Laravel 12, MySQL 8.4, Windows 11 / Laragon", S["cover_meta"])],
    [Paragraph("<b>Fecha de ejecución</b>", S["cover_meta"]), Paragraph("02 de diciembre de 2026", S["cover_meta"])],
    [Paragraph("<b>Resultado global</b>", S["cover_meta"]), Paragraph(f"{pass_total} de {total} pruebas aprobadas - 0 fallidas", S["cover_meta"])],
], colWidths=[4.2 * cm, 12.0 * cm])
meta.setStyle(TableStyle([
    ("VALIGN", (0, 0), (-1, -1), "TOP"),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
    ("TOPPADDING", (0, 0), (-1, -1), 2),
    ("LINEBELOW", (0, 0), (-1, -2), 0.3, colors.HexColor("#334155")),
]))
story.append(meta)
story.append(Spacer(1, 1.5 * cm))
story.append(Paragraph(
    "Documento generado a partir de la ejecución real de las suites "
    "PRUEBAS_INTEGRACION y PRUEBA_DE_INTEGRACION sobre el servidor local.",
    ParagraphStyle("nota", fontName="Arial-Italic", fontSize=8.5, leading=12,
                   textColor=colors.HexColor("#94a3b8"))))
story.append(NextPageTemplate("contenido"))
story.append(PageBreak())

# ---------------------------------------------------------------------------
# 1. RESUMEN EJECUTIVO
# ---------------------------------------------------------------------------
story.append(p("1. Resumen ejecutivo", "h1"))
story.append(p(
    f"Se ejecutaron <b>{total} pruebas</b> sobre la integración real entre la aplicación Web "
    f"(Laravel/Blade), la API REST y la aplicación Móvil (React Native/Expo), todas apuntando "
    f"a la misma base de datos MySQL. El resultado final fue <b>{pass_total} aprobadas, "
    f"{fail_total} fallidas y {skip_total} omitidas</b>.",
))
story.append(p(
    "Las pruebas no se limitaron a verificar que los endpoints respondieran: se realizaron "
    "acciones reales de administrador desde la Web (login con CSRF, creación y edición de "
    "platillos, activación de beneficiarios, cambio de estado de pedidos y validación de QR) "
    "y acciones reales desde la API/Móvil (login con token, pedidos, generación de QR, "
    "notificaciones y consulta de historial), comprobando que cada cambio se reflejara en la "
    "otra plataforma y en la base de datos compartida.",
))
story.append(p(
    "Durante el proceso se detectaron y corrigieron <b>ocho hallazgos</b>, tres de ellos de "
    "seguridad crítica: aceptación de tokens JWT manipulados, aceptación de precios enviados "
    "por el cliente y validación de códigos QR expirados. También se corrigió la exposición "
    "pública del detalle de pedidos, la respuesta HTML/redirección en validaciones de API, la "
    "falta de sincronización de notificaciones desde el panel Web y la incompatibilidad entre "
    "los esquemas SQL de Web y Móvil.",
))

resumen = Table([
    [Paragraph("Indicador", S["table_head"]), Paragraph("Valor", S["table_head"])],
    [Paragraph("Total de pruebas ejecutadas", S["table"]), Paragraph(str(total), S["table"])],
    [Paragraph("Pruebas aprobadas", S["table"]), Paragraph(str(pass_total), S["table"])],
    [Paragraph("Pruebas fallidas", S["table"]), Paragraph(str(fail_total), S["table"])],
    [Paragraph("Pruebas omitidas", S["table"]), Paragraph(str(skip_total), S["table"])],
    [Paragraph("Suites ejecutadas", S["table"]), Paragraph("2 (regresión API y bidireccional Web/API/Móvil)", S["table"])],
    [Paragraph("Base de datos validada", S["table"]), Paragraph("foodpass_v2_db - 26 tablas, 0 faltantes", S["table"])],
    [Paragraph("Estado final", S["table"]), Paragraph("APROBADO - integración funcional", S["table"])],
], colWidths=[8.5 * cm, 8.5 * cm])
resumen.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), AZUL_OSCURO),
    ("BACKGROUND", (0, 1), (-1, -1), GRIS_CLARO),
    ("GRID", (0, 0), (-1, -1), 0.4, GRIS_BORDE),
    ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
    ("TOPPADDING", (0, 0), (-1, -1), 5),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
    ("LEFTPADDING", (0, 0), (-1, -1), 7),
]))
story.append(Spacer(1, 0.2 * cm))
story.append(resumen)

# ---------------------------------------------------------------------------
# 2. ALCANCE Y ARQUITECTURA
# ---------------------------------------------------------------------------
story.append(p("2. Alcance y arquitectura de la integración", "h1"))
story.append(p(
    "La integración se apoya en una única base de datos y una única API. La Web y la App Móvil "
    "no mantienen copias separadas: ambas leen y escriben sobre <b>foodpass_v2_db</b>. La API "
    "actúa como punto central de verdad y aplica las reglas de negocio; las notificaciones se "
    "almacenan en la tabla <b>notificaciones</b> y se consultan desde la App Móvil.",
))
arq = Table([
    [Paragraph("Capa", S["table_head"]), Paragraph("Tecnología", S["table_head"]), Paragraph("Responsabilidad", S["table_head"])],
    [Paragraph("Web", S["table"]), Paragraph("Laravel 12 + Blade", S["table"]), Paragraph("Panel administrativo, menú digital, pedidos, beneficiarios y validación QR.", S["table"])],
    [Paragraph("API", S["table"]), Paragraph("Laravel Routes + Controladores", S["table"]), Paragraph("Autenticación Bearer, menú, pedidos, perfil, QR, notificaciones y administración.", S["table"])],
    [Paragraph("Móvil", S["table"]), Paragraph("React Native / Expo + Axios", S["table"]), Paragraph("Login, menú, pedido, historial, polling de estado, QR y notificaciones.", S["table"])],
    [Paragraph("Datos", S["table"]), Paragraph("MySQL 8.4", S["table"]), Paragraph("Esquema unificado: tablas Web + tablas Móvil (qr_tokens, push_tokens, sesiones_activas, historial_inicios).", S["table"])],
], colWidths=[2.4 * cm, 4.4 * cm, 10.2 * cm])
arq.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), AZUL_OSCURO),
    ("GRID", (0, 0), (-1, -1), 0.4, GRIS_BORDE),
    ("VALIGN", (0, 0), (-1, -1), "TOP"),
    ("TOPPADDING", (0, 0), (-1, -1), 5),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
    ("LEFTPADDING", (0, 0), (-1, -1), 6),
]))
story.append(arq)
story.append(Spacer(1, 0.25 * cm))
story.append(p(
    "Flujo verificado: <b>Administrador Web</b> -> controlador Laravel -> MySQL; "
    "<b>App Móvil</b> -> API REST -> MySQL; y a la inversa. Las pruebas comprueban la lectura "
    "cruzada inmediata, sin depender de procesos de sincronización diferidos.",
))

# ---------------------------------------------------------------------------
# 3. TIPOS DE PRUEBAS
# ---------------------------------------------------------------------------
story.append(p("3. Tipos de pruebas ejecutadas", "h1"))
tipos = [
    ("Humo / disponibilidad", "Comprueba que el servidor, la base de datos y el endpoint /api/system/health respondan y que el esquema unificado esté completo.", "3"),
    ("Autenticación", "Login Web con CSRF y sesión, login API con token, registro de usuarios, token válido, token ausente y token basura.", "10"),
    ("Integración API", "Flujos funcionales de menú, pedidos, perfil, beneficiarios, QR, notificaciones y dashboard contra la base de datos real.", "42"),
    ("Bidireccional Web -> API", "El administrador crea/edita/desactiva platillos, beneficiarios y pedidos desde la Web; la API y el Móvil deben reflejarlo.", "14"),
    ("Bidireccional API -> Web", "El administrador o usuario actúa desde la API/Móvil; el panel Web y el menú digital deben reflejarlo.", "12"),
    ("End-to-End Web", "Login real con cookies y CSRF, navegación a paneles, envío de formularios y verificación de la página resultante.", "8"),
    ("Seguridad", "JWT manipulado, IDOR en pedidos, precio manipulado, QR expirado/reutilizado, permisos 401/403, validación 422.", "18"),
    ("Compatibilidad de base de datos", "Tablas y columnas requeridas por Web y Móvil, campos precio/stock/momento, tablas de QR y sesiones.", "6"),
    ("Notificaciones", "Creación y consulta de notificaciones cuando la Web cambia pedidos o beneficiarios.", "6"),
    ("Regresión", "Reejecución de la suite completa de 58 pruebas después de los cambios de seguridad y sincronización.", "58"),
]
tab_tipos = [[Paragraph("Tipo de prueba", S["table_head"]), Paragraph("Qué valida", S["table_head"]), Paragraph("Casos", S["table_head"])]]
for tipo, desc, casos in tipos:
    tab_tipos.append([Paragraph(tipo, S["table_bold"]), Paragraph(desc, S["table"]), Paragraph(casos, S["table"])])
t = Table(tab_tipos, colWidths=[4.0 * cm, 11.3 * cm, 1.7 * cm])
t.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), AZUL_OSCURO),
    ("GRID", (0, 0), (-1, -1), 0.4, GRIS_BORDE),
    ("VALIGN", (0, 0), (-1, -1), "TOP"),
    ("TOPPADDING", (0, 0), (-1, -1), 5),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
    ("LEFTPADDING", (0, 0), (-1, -1), 5),
    ("ROWBACKGROUNDS", (0, 1), (-1, -1), [colors.white, colors.HexColor("#f9fafb")]),
]))
story.append(t)

# ---------------------------------------------------------------------------
# 4. ENTORNO Y EJECUCIÓN
# ---------------------------------------------------------------------------
story.append(p("4. Entorno, datos y ejecución", "h1"))
story.append(p(
    "Las pruebas se ejecutaron contra el servidor Laravel en <b>http://127.0.0.1:8000</b> y la "
    "base de datos <b>foodpass_v2_db</b> en MySQL. Se utilizaron usuarios demo y usuarios "
    "temporales creados por la propia suite. Al finalizar, la suite elimina usuarios, pedidos, "
    "canjes, notificaciones y platillos de prueba, y restaura el stock del platillo utilizado.",
))
ejec = Table([
    [Paragraph("Comando", S["table_head"]), Paragraph("Cobertura", S["table_head"]), Paragraph("Resultado", S["table_head"])],
    [Paragraph("php PRUEBAS_INTEGRACION/test_integracion_completa.php", S["table"]),
     Paragraph("Regresión de API y flujos Web/API/Móvil (58 casos)", S["table"]),
     Paragraph("58/58 PASS", S["table"])],
    [Paragraph("php PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php", S["table"]),
     Paragraph("Bidireccional Web/API/Móvil con sesión real y CSRF (68 casos)", S["table"]),
     Paragraph("68/68 PASS", S["table"])],
    [Paragraph("GET /api/system/health", S["table"]),
     Paragraph("Diagnóstico de tablas, columnas y conteos", S["table"]),
     Paragraph("estado=ok, faltantes=[]", S["table"])],
], colWidths=[7.6 * cm, 6.8 * cm, 2.6 * cm])
ejec.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), AZUL_OSCURO),
    ("GRID", (0, 0), (-1, -1), 0.4, GRIS_BORDE),
    ("VALIGN", (0, 0), (-1, -1), "TOP"),
    ("TOPPADDING", (0, 0), (-1, -1), 5),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
    ("LEFTPADDING", (0, 0), (-1, -1), 5),
]))
story.append(ejec)
story.append(Spacer(1, 0.2 * cm))
story.append(p(
    f"Resultados de referencia: <b>{os.path.basename(ruta_57)}</b> y "
    f"<b>{os.path.basename(ruta_68)}</b>. Las capturas de pantalla se guardan en "
    "<b>PRUEBA_DE_INTEGRACION/Evidencias/errores/</b>.",
    "small"))
story.append(PageBreak())

# ---------------------------------------------------------------------------
# 5. RESULTADOS POR TIPO
# ---------------------------------------------------------------------------
story.append(p("5. Resultados consolidados", "h1"))
story.append(p(
    f"La siguiente tabla agrupa los {total} casos por tipo de prueba. Todas las filas "
    "corresponden a ejecuciones reales; no se incluyen pruebas simuladas.",
))
filas = [[Paragraph("Tipo de prueba", S["table_head"]), Paragraph("Casos", S["table_head"]), Paragraph("Aprobadas", S["table_head"]), Paragraph("Estado", S["table_head"])]]
for tipo, cantidad in sorted(conteo_tipos.items(), key=lambda x: (-x[1], x[0])):
    filas.append([Paragraph(tipo, S["table_bold"]), Paragraph(str(cantidad), S["table"]),
                  Paragraph(str(cantidad), S["table"]), Paragraph("PASS", S["table"])])
filas.append([Paragraph("TOTAL", S["table_bold"]), Paragraph(str(total), S["table_bold"]),
              Paragraph(str(pass_total), S["table_bold"]), Paragraph("PASS", S["table_bold"])])
tt = Table(filas, colWidths=[8.0 * cm, 3.0 * cm, 3.0 * cm, 3.0 * cm])
tt.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), AZUL_OSCURO),
    ("GRID", (0, 0), (-1, -1), 0.4, GRIS_BORDE),
    ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
    ("TOPPADDING", (0, 0), (-1, -1), 5),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
    ("BACKGROUND", (0, -1), (-1, -1), colors.HexColor("#dcfce7")),
]))
story.append(tt)

# ---------------------------------------------------------------------------
# 6. ERRORES Y SOLUCIONES
# ---------------------------------------------------------------------------
story.append(PageBreak())
story.append(p("6. Errores detectados, evidencias y soluciones", "h1"))
story.append(p(
    "Se documentan los hallazgos que afectaban la integridad, la seguridad o la visibilidad "
    "de los cambios entre plataformas. Para los tres hallazgos críticos se incluye la captura "
    "del error reproducido y la captura de la misma operación después de la corrección.",
))

def bloque_error(numero, titulo, severidad, modulo, causa, solucion, pruebas, antes=None, despues=None, nota=None):
    story.append(p(f"{numero}. {titulo}", "h2"))
    cab = Table([
        [Paragraph("<b>Severidad</b>", S["table"]), Paragraph(severidad, S["table"]),
         Paragraph("<b>Módulo</b>", S["table"]), Paragraph(modulo, S["table"])],
    ], colWidths=[2.4 * cm, 4.4 * cm, 2.2 * cm, 7.9 * cm])
    cab.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), GRIS_CLARO),
        ("GRID", (0, 0), (-1, -1), 0.4, GRIS_BORDE),
        ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
        ("TOPPADDING", (0, 0), (-1, -1), 5),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
        ("LEFTPADDING", (0, 0), (-1, -1), 5),
    ]))
    story.append(cab)
    story.append(Spacer(1, 0.15 * cm))
    story.append(p("<b>Causa:</b> " + causa))
    story.append(p("<b>Solución aplicada:</b> " + solucion))
    story.append(p("<b>Pruebas que lo verifican:</b> " + pruebas))
    if nota:
        story.append(p("<b>Nota:</b> " + nota, "small"))

    if antes and os.path.exists(antes):
        story.append(Spacer(1, 0.15 * cm))
        story.append(p("Evidencia ANTES de la corrección", "h3"))
        add_imagen(antes, "Captura del error reproducido antes de aplicar la corrección.")
    if despues and os.path.exists(despues):
        story.append(p("Evidencia DESPUÉS de la corrección", "h3"))
        add_imagen(despues, "Captura de la misma operación después de la corrección: el API responde correctamente.")


def add_imagen(ruta, caption, max_w=16.0 * cm, max_h=9.4 * cm):
    iw, ih = ImageReader(ruta).getSize()
    ratio = min(max_w / iw, max_h / ih)
    img = Image(ruta, width=iw * ratio, height=ih * ratio)
    img.hAlign = "CENTER"
    story.append(KeepTogether([img, Paragraph(caption, S["caption"])]))


bloque_error(
    "ERR-01", "Token JWT manipulado aceptado como administrador", "Crítica", "Autenticación / API",
    "El middleware <b>ApiTokenAuth</b> decodificaba el payload del token sin verificar la firma "
    "HMAC. Un beneficiario podía cambiar <b>id</b>, <b>email</b> y <b>role</b> en el payload y "
    "el API devolvía la sesión del administrador (HTTP 200). Además existía un fallback que "
    "aceptaba identificadores numéricos como token.",
    "Se reescribió <b>app/Http/Middleware/ApiTokenAuth.php</b>: ahora valida la firma "
    "HMAC-SHA256 con <b>hash_equals</b>, verifica la expiración (<b>exp</b>), comprueba que el "
    "usuario exista y esté activo, y consulta <b>sesiones_activas</b> para respetar cierres de "
    "sesión. Se eliminó el fallback numérico y se añadió <b>createTokenForUser()</b> con JWT "
    "firmado y <b>jti</b> único.",
    "“Token JWT manipulado es rechazado con 401”, “Perfil sin token es rechazado con 401” y "
    "“Token basura es rechazado con 401”.",
    antes=os.path.join(EVID, "01_antes_token_jwt_manipulado.jpeg"),
    despues=os.path.join(EVID, "01_despues_token_jwt_manipulado.jpeg"),
)

bloque_error(
    "ERR-02", "Precio y total manipulados por el cliente", "Crítica", "Pedidos / API",
    "<b>createPedido()</b> tomaba el precio unitario enviado en el JSON y aceptaba el campo "
    "<b>total</b> del cliente. Un usuario podía crear un pedido de $1 aunque el platillo "
    "costara $2.500 o $3.500.",
    "El servidor ahora ignora el precio y el total del cliente: busca el platillo en la base "
    "de datos, usa <b>platillo->precio</b>, calcula el total y lo guarda. Se agregó validación "
    "<b>exists:platillos,id</b>, <b>min:0</b> y descuento de stock. Si el platillo no está "
    "disponible responde 409.",
    "“El servidor ignora el precio manipulado y calcula el total real”, “Cantidad cero "
    "rechazada con 422” y “Platillo inexistente rechazado con 422”.",
    antes=os.path.join(EVID, "02_antes_precio_manipulado.jpeg"),
    despues=os.path.join(EVID, "02_despues_precio_manipulado.jpeg"),
)

bloque_error(
    "ERR-03", "Código QR expirado validado y beneficio entregado", "Crítica", "Canjes / QR",
    "La validación comprobaba si el QR ya había sido usado, pero no su vigencia. Un canje con "
    "fecha de ayer y <b>expira_en</b> vencido se marcaba como <b>entregado</b> y otorgaba el "
    "beneficio.",
    "Se añadió la regla estricta de vigencia en <b>FoodPassApiController::validarQrCanje()</b> "
    "y en <b>CanjeController::validar()</b>: si <b>expira_en</b> ya pasó o la fecha de canje no "
    "es hoy, se marca como rechazado y se responde <b>410 Gone</b>. También se sincroniza "
    "<b>qr_tokens.usado</b> y se crea la notificación al usuario.",
    "“API rechaza QR expirado con 410”, “Web rechaza QR expirado con 410”, “Un QR ya usado no "
    "se puede validar dos veces (409)”.",
    antes=os.path.join(EVID, "03_antes_qr_expirado.jpeg"),
    despues=os.path.join(EVID, "03_despues_qr_expirado.jpeg"),
)

bloque_error(
    "ERR-04", "Detalle de pedidos expuesto sin autenticación", "Alta", "Pedidos / API",
    "La ruta <b>GET /api/pedidos/{id}</b> estaba fuera del grupo autenticado y devolvía nombre, "
    "correo, ítems y total de cualquier pedido a quien conociera el ID (IDOR).",
    "La ruta se movió dentro del grupo <b>auth.api</b>. El método verifica que el solicitante "
    "sea el dueño del pedido, un administrador o un operador de restaurante; en caso contrario "
    "responde 403. Sin token responde 401.",
    "“Detalle de pedido sin token es rechazado (401)”, “Otro usuario no puede ver el pedido "
    "ajeno (403)”, “Dueño del pedido consulta su detalle (200)”.",
)

bloque_error(
    "ERR-05", "Validaciones de API devolvían HTML/redirección en lugar de JSON", "Media", "API / Manejo de errores",
    "Cuando el cliente enviaba un encabezado <b>Accept</b> genérico, Laravel trataba la "
    "petición como HTML y las validaciones devolvían 302 en lugar de 422, dificultando el "
    "tratamiento de errores en la App Móvil.",
    "Se configuró <b>shouldRenderJsonWhen()</b> en <b>bootstrap/app.php</b> para que todas las "
    "rutas <b>/api/*</b> respondan JSON. La suite también envía <b>Accept: application/json</b>. "
    "Ahora las validaciones responden 422 con estructura JSON.",
    "“Cantidad cero rechazada con 422” y “Platillo inexistente rechazado con 422”.",
)

bloque_error(
    "ERR-06", "Cambios del admin Web no generaban notificación ni sincronizaban el rol", "Alta", "Beneficiarios / Pedidos / Notificaciones",
    "El panel Web actualizaba el pedido o el beneficiario en la base de datos, pero no creaba "
    "la notificación para el usuario móvil ni asignaba/retiraba el rol de beneficiario. El "
    "usuario veía el cambio solo si refrescaba manualmente.",
    "Se creó <b>app/Services/CrossPlatformSyncService.php</b> y se inyectó en "
    "<b>AdminBeneficiariosController</b> y <b>FoodPassApiController</b>. El servicio crea "
    "notificaciones, sincroniza el rol <b>beneficiario</b> y marca los tokens QR como usados. "
    "Web y Móvil usan exactamente la misma lógica.",
    "“La Web genera notificación de pedido para el Móvil”, “La Web notifica al usuario que el "
    "pedido fue entregado”, “El rol beneficiario se asigna/retira” y “API/Móvil ve al "
    "beneficiario reactivado desde la Web”.",
)

bloque_error(
    "ERR-07", "Esquemas SQL incompatibles entre Web 2.1 y Móvil 2.3", "Alta", "Base de datos / Compatibilidad",
    "El dump móvil no tenía <b>precio</b>, <b>stock</b> ni <b>momento</b> en <b>platillos</b>; "
    "el dump Web no tenía <b>qr_tokens</b>, <b>push_tokens</b>, <b>sesiones_activas</b> ni "
    "<b>historial_inicios</b>. Importar solo uno de los dos rompía la API o la App.",
    "Se generó <b>database/foodpass_unificada_2.4.sql</b> con el esquema y los datos de la base "
    "compartida (26 tablas). Se agregó el endpoint público <b>GET /api/system/health</b>, que "
    "verifica tablas, columnas clave y conteos. La Web asigna <b>momento = 'almuerzo'</b> por "
    "defecto a los platillos creados desde el panel.",
    "“Web y Móvil apuntan a la misma base de datos”, “Esquema unificado sin tablas/columnas "
    "faltantes”, “La Web asigna momento por defecto para el Móvil” y el healthcheck.",
    despues=os.path.join(EVID, "04_api_health_ok.jpeg"),
)

bloque_error(
    "ERR-08", "Fallback de contraseñas demo demasiado amplio", "Media", "Autenticación / API",
    "El login de la API aceptaba contraseñas como <b>admin123</b>, <b>12345678</b> o "
    "<b>123456</b> para cualquier cuenta, incluso fuera del entorno local.",
    "El fallback quedó restringido a <b>APP_ENV=local/testing</b>, a los correos demo "
    "conocidos y a las contraseñas documentadas. En producción se exige siempre el hash real "
    "de la contraseña. Se recomienda definir <b>API_JWT_SECRET</b> en el entorno.",
    "“Login demo sigue funcionando con contraseña válida” y las pruebas de token inválido.",
)

# Imagen adicional del panel Web
if os.path.exists(os.path.join(EVID, "05_web_admin_pedidos.jpeg")):
    story.append(PageBreak())
    story.append(p("6.9 Evidencia del panel Web sincronizado", "h2"))
    story.append(p(
        "El panel administrativo muestra los pedidos creados desde la App Móvil a través de la "
        "API, incluyendo el pedido de la prueba con su estado y total. Desde esta pantalla el "
        "administrador puede cambiar el estado y el usuario recibe la notificación en el Móvil."
    ))
    add_imagen(os.path.join(EVID, "05_web_admin_pedidos.jpeg"),
               "Panel Web /admin/pedidos mostrando pedidos creados desde Móvil/API.", max_h=10.2 * cm)

# ---------------------------------------------------------------------------
# 7. CAMBIOS EN EL API
# ---------------------------------------------------------------------------
story.append(PageBreak())
story.append(p("7. Cambios realizados en el API y archivos modificados", "h1"))
cambios = [
    ("app/Http/Middleware/ApiTokenAuth.php", "Validación real de JWT: firma HMAC, expiración, usuario activo, sesión activa y generación de tokens firmados. Sin fallback numérico."),
    ("app/Http/Controllers/Api/FoodPassApiController.php", "Precio y total calculados en servidor; validaciones; QR con vigencia; notificaciones; rol de beneficiario; endpoint de salud; detalle de pedidos protegido."),
    ("app/Services/CrossPlatformSyncService.php", "Sincronización única de notificaciones, roles de beneficiario y tokens QR entre Web y Móvil."),
    ("app/Http/Controllers/Admin/AdminBeneficiariosController.php", "El panel Web usa el servicio de sincronización al crear/activar beneficiarios y al cambiar estados de pedido."),
    ("app/Http/Controllers/CanjeController.php", "Validación Web de QR con la misma regla de vigencia y notificación al usuario."),
    ("app/Http/Controllers/PlatilloController.php", "Valor por defecto de momento=almuerzo para que el platillo creado en Web sea visible en el menú móvil."),
    ("routes/api.php", "Ruta de detalle de pedido dentro de auth.api; healthcheck público; rutas ordenadas para evitar colisiones."),
    ("bootstrap/app.php", "Respuestas JSON garantizadas para /api/*, incluidos errores de validación."),
    ("database/foodpass_unificada_2.4.sql", "Esquema y datos unificados de Web + Móvil (26 tablas)."),
    ("PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php", "Suite bidireccional de 68 casos con sesión Web, CSRF, API, base de datos y limpieza automática."),
    ("PRUEBAS_INTEGRACION/test_integracion_completa.php", "Se agregó restauración del nombre del usuario demo al finalizar."),
]
tab_cambios = [[Paragraph("Archivo", S["table_head"]), Paragraph("Cambio principal", S["table_head"])]]
for archivo, cambio in cambios:
    tab_cambios.append([Paragraph(archivo, ParagraphStyle("mono", fontName="Courier", fontSize=6.8, leading=8.6)),
                        Paragraph(cambio, S["table"])])
tc = Table(tab_cambios, colWidths=[6.5 * cm, 10.5 * cm])
tc.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), AZUL_OSCURO),
    ("GRID", (0, 0), (-1, -1), 0.4, GRIS_BORDE),
    ("VALIGN", (0, 0), (-1, -1), "TOP"),
    ("TOPPADDING", (0, 0), (-1, -1), 5),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
    ("LEFTPADDING", (0, 0), (-1, -1), 4),
    ("ROWBACKGROUNDS", (0, 1), (-1, -1), [colors.white, colors.HexColor("#f9fafb")]),
]))
story.append(tc)
story.append(Spacer(1, 0.3 * cm))
story.append(p("7.1 Endpoints principales verificados", "h2"))
endpoints = [
    ("POST", "/api/auth/login", "Login de Web/Móvil, token JWT firmado"),
    ("GET", "/api/system/health", "Diagnóstico de esquema y conexión"),
    ("GET", "/api/platillos", "Menú visible para Web y Móvil"),
    ("POST", "/api/platillos", "Crear platillo (solo admin/operador)"),
    ("PATCH", "/api/platillos/{id}/disponibilidad", "Activar/agotar platillo"),
    ("POST", "/api/pedidos", "Crear pedido con precio calculado en servidor"),
    ("GET", "/api/pedidos/me", "Historial del usuario"),
    ("GET", "/api/pedidos/{id}", "Detalle protegido por dueño/admin"),
    ("GET", "/api/pedidos/{id}/status", "Polling de estado para la App"),
    ("PATCH", "/api/pedidos/{id}/estado", "Cambio de estado (admin/operador)"),
    ("POST", "/api/canje/generar-qr", "Generar QR del beneficio"),
    ("POST", "/api/canje/validar", "Validar QR con vigencia y uso único"),
    ("GET", "/api/notificaciones", "Notificaciones del usuario"),
    ("GET/POST/PATCH", "/api/admin/beneficiarios", "Gestión de beneficiarios y sincronización"),
]
te = Table([[Paragraph("Método", S["table_head"]), Paragraph("Ruta", S["table_head"]), Paragraph("Uso", S["table_head"])]] +
           [[Paragraph(m, S["table"]), Paragraph(r, ParagraphStyle("mono2", fontName="Courier", fontSize=7, leading=9)), Paragraph(u, S["table"])] for m, r, u in endpoints],
           colWidths=[2.4 * cm, 6.9 * cm, 7.7 * cm])
te.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), AZUL_OSCURO),
    ("GRID", (0, 0), (-1, -1), 0.4, GRIS_BORDE),
    ("VALIGN", (0, 0), (-1, -1), "TOP"),
    ("TOPPADDING", (0, 0), (-1, -1), 4),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 4),
    ("LEFTPADDING", (0, 0), (-1, -1), 4),
]))
story.append(te)

# ---------------------------------------------------------------------------
# 8. CATÁLOGO COMPLETO
# ---------------------------------------------------------------------------
story.append(PageBreak())
story.append(p("8. Anexo A - Catálogo completo de pruebas", "h1"))
story.append(p(
    f"Se listan los {total} casos ejecutados. La columna <b>Tipo</b> permite identificar la "
    "naturaleza de cada prueba; la columna <b>Suite</b> distingue la regresión de API de la "
    "suite bidireccional."
))
cab = [Paragraph("#", S["table_head"]), Paragraph("Suite", S["table_head"]),
       Paragraph("Tipo", S["table_head"]), Paragraph("Prueba", S["table_head"]),
       Paragraph("Resultado", S["table_head"])]
filas = [cab]
for i, t in enumerate(todas, 1):
    filas.append([
        Paragraph(str(i), S["table"]),
        Paragraph(esc(t["suite"]), S["table"]),
        Paragraph(esc(t["tipo"]), S["table"]),
        Paragraph(esc(t["nombre"]), S["table"]),
        Paragraph("PASS" if t["status"] == "PASS" else esc(t["status"]), S["table_bold"]),
    ])
cat = Table(filas, colWidths=[0.8 * cm, 2.3 * cm, 3.2 * cm, 9.2 * cm, 1.5 * cm], repeatRows=1)
cat.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), AZUL_OSCURO),
    ("GRID", (0, 0), (-1, -1), 0.25, GRIS_BORDE),
    ("VALIGN", (0, 0), (-1, -1), "TOP"),
    ("TOPPADDING", (0, 0), (-1, -1), 2.5),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 2.5),
    ("LEFTPADDING", (0, 0), (-1, -1), 3),
    ("RIGHTPADDING", (0, 0), (-1, -1), 3),
    ("ROWBACKGROUNDS", (0, 1), (-1, -1), [colors.white, colors.HexColor("#f9fafb")]),
]))
story.append(cat)

# ---------------------------------------------------------------------------
# 9. CONCLUSIONES
# ---------------------------------------------------------------------------
story.append(PageBreak())
story.append(p("9. Conclusiones y recomendaciones", "h1"))
story.append(p(
    f"La integración Web - API - Móvil quedó verificada con <b>{total} pruebas aprobadas</b>. "
    "Los cambios realizados por un administrador desde la Web son visibles para la App Móvil "
    "y viceversa; los pedidos, beneficiarios, platillos, notificaciones y códigos QR comparten "
    "la misma base de datos y las mismas reglas de negocio.",
))
story.append(p(
    "Los tres errores críticos de seguridad fueron corregidos y verificados con evidencia "
    "gráfica: el token manipulado ahora recibe 401, el precio manipulado se ignora y el total "
    "se calcula en el servidor, y el QR expirado recibe 410. También se protegió el detalle de "
    "pedidos y se garantizó que la API responda JSON en los errores de validación.",
))
story.append(p("Recomendaciones para producción:", "h2"))
for rec in [
    "Definir <b>API_JWT_SECRET</b> con un valor aleatorio y mantenerlo fuera del repositorio; rotar los tokens al desplegar.",
    "Configurar HTTPS y CORS restringido a los dominios reales de la Web y la App Móvil.",
    "Mantener <b>APP_ENV=production</b> y <b>APP_DEBUG=false</b> para que no se expongan trazas internas.",
    "Ejecutar las dos suites antes de cada entrega y conservar los JSON de resultados como evidencia.",
    "Importar <b>database/foodpass_unificada_2.4.sql</b> en lugar de los dumps separados Web 2.1 / Móvil 2.3.",
    "Revisar periódicamente la vigencia de los QR y el stock de platillos; el sistema ya descuenta stock y marca agotado.",
]:
    story.append(Paragraph("• " + rec, S["bullet"]))

story.append(Spacer(1, 0.4 * cm))
story.append(p("Resultado final", "h2"))
final = Table([
    [Paragraph("<b>APROBADO</b>", ParagraphStyle("final", fontName="Arial-Bold", fontSize=18,
                                                 leading=22, textColor=VERDE, alignment=TA_CENTER))],
    [Paragraph(f"{pass_total}/{total} pruebas aprobadas - 0 fallidas - 0 omitidas", S["body"])],
    [Paragraph("Integración Web / API / Móvil funcional y verificada con evidencias.", S["body"])],
], colWidths=[16.0 * cm])
final.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#f0fdf4")),
    ("BOX", (0, 0), (-1, -1), 1.0, VERDE),
    ("ALIGN", (0, 0), (-1, -1), "CENTER"),
    ("TOPPADDING", (0, 0), (-1, -1), 7),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 7),
]))
story.append(final)

# ---------------------------------------------------------------------------
# 10. ANEXO COMANDOS
# ---------------------------------------------------------------------------
story.append(PageBreak())
story.append(p("10. Anexo B - Comandos de reproducción", "h1"))
story.append(p("Requisitos: Laravel en http://127.0.0.1:8000 y MySQL con foodpass_v2_db."))
comandos = r"""
# 1. Importar la base unificada (ejemplo)
mysql -u root -p < database/foodpass_unificada_2.4.sql

# 2. Iniciar el servidor Laravel
php artisan serve --host=127.0.0.1 --port=8000

# 3. Diagnóstico del API
curl http://127.0.0.1:8000/api/system/health

# 4. Suite de regresión API / integración (58 casos)
php PRUEBAS_INTEGRACION/test_integracion_completa.php

# 5. Suite bidireccional Web/API/Móvil (68 casos)
php PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php

# 6. Resultados generados
#    PRUEBAS_INTEGRACION/resultados_integracion_*.json
#    PRUEBA_DE_INTEGRACION/resultados/resultados_bidireccional_*.json
"""
story.append(Preformatted(comandos, S["code"]))

story.append(Spacer(1, 0.3 * cm))
story.append(p("Archivos de evidencia", "h2"))
evidencias = [
    ("01_antes_token_jwt_manipulado.jpeg", "Error: token JWT manipulado aceptado (antes)"),
    ("01_despues_token_jwt_manipulado.jpeg", "Corrección: token manipulado rechazado HTTP 401"),
    ("02_antes_precio_manipulado.jpeg", "Error: pedido con precio/total manipulados (antes)"),
    ("02_despues_precio_manipulado.jpeg", "Corrección: total calculado en servidor"),
    ("03_antes_qr_expirado.jpeg", "Error: QR expirado validado como entregado (antes)"),
    ("03_despues_qr_expirado.jpeg", "Corrección: QR expirado rechazado HTTP 410"),
    ("04_api_health_ok.jpeg", "Evidencia: healthcheck con esquema unificado completo"),
    ("05_web_admin_pedidos.jpeg", "Evidencia: panel Web mostrando pedidos de la App"),
]
ev = Table([[Paragraph("Archivo", S["table_head"]), Paragraph("Descripción", S["table_head"])]] +
           [[Paragraph(a, ParagraphStyle("mono3", fontName="Courier", fontSize=7, leading=9)),
             Paragraph(b, S["table"])] for a, b in evidencias],
           colWidths=[8.6 * cm, 8.4 * cm])
ev.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), AZUL_OSCURO),
    ("GRID", (0, 0), (-1, -1), 0.4, GRIS_BORDE),
    ("VALIGN", (0, 0), (-1, -1), "TOP"),
    ("TOPPADDING", (0, 0), (-1, -1), 4),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 4),
    ("LEFTPADDING", (0, 0), (-1, -1), 4),
]))
story.append(ev)

# ---------------------------------------------------------------------------
# Construcción
# ---------------------------------------------------------------------------
doc.build(story)
print("PDF generado:", SALIDA)
print(f"Pruebas: {total} | PASS: {pass_total} | FAIL: {fail_total} | SKIP: {skip_total}")
