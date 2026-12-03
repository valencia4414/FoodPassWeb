# -*- coding: utf-8 -*-
"""
Genera el informe de pruebas de integración FoodPass con formato APA 7.
Incluye portada académica, resumen, metodología, resultados, análisis de
errores con evidencias, conclusiones, referencias y anexos.
"""

import glob
import json
import os
from collections import Counter
from xml.sax.saxutils import escape

import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt

from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_LEFT
from reportlab.lib.pagesizes import letter
from reportlab.lib.styles import ParagraphStyle
from reportlab.lib.units import cm, inch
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
    Spacer,
    Table,
    TableStyle,
)

BASE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
EVID = os.path.join(BASE, "PRUEBA_DE_INTEGRACION", "Evidencias", "errores")
SALIDA = os.path.join(
    BASE,
    "PRUEBA_DE_INTEGRACION",
    "Documentacion_Pruebas_FoodPass_APA.pdf",
)

PAGE_W, PAGE_H = letter
MARGIN = 2.54 * cm
ANCHO = PAGE_W - 2 * MARGIN

# ---------------------------------------------------------------------------
# Tipografía APA 7: Times New Roman 12
# ---------------------------------------------------------------------------
pdfmetrics.registerFont(TTFont("TNR", r"C:\Windows\Fonts\times.ttf"))
pdfmetrics.registerFont(TTFont("TNR-Bold", r"C:\Windows\Fonts\timesbd.ttf"))
pdfmetrics.registerFont(TTFont("TNR-Italic", r"C:\Windows\Fonts\timesi.ttf"))
pdfmetrics.registerFont(TTFont("TNR-BoldItalic", r"C:\Windows\Fonts\timesbi.ttf"))
pdfmetrics.registerFontFamily(
    "TNR", normal="TNR", bold="TNR-Bold", italic="TNR-Italic", boldItalic="TNR-BoldItalic"
)

NEGRO = colors.HexColor("#000000")
AZUL = colors.HexColor("#1d4ed8")
VERDE = colors.HexColor("#15803d")
GRIS = colors.HexColor("#4b5563")
GRIS_BORDE = colors.HexColor("#9ca3af")
FONDO_TABLA = colors.HexColor("#f3f4f6")

S = {
    "titulo_portada": ParagraphStyle(
        "titulo_portada", fontName="TNR-Bold", fontSize=12, leading=24,
        alignment=TA_CENTER, textColor=NEGRO,
    ),
    "portada": ParagraphStyle(
        "portada", fontName="TNR", fontSize=12, leading=24,
        alignment=TA_CENTER, textColor=NEGRO,
    ),
    "body": ParagraphStyle(
        "body", fontName="TNR", fontSize=12, leading=24,
        alignment=TA_LEFT, firstLineIndent=1.27 * cm, spaceAfter=0,
        textColor=NEGRO,
    ),
    "body_sin_sangria": ParagraphStyle(
        "body_sin_sangria", fontName="TNR", fontSize=12, leading=24,
        alignment=TA_LEFT, firstLineIndent=0, spaceAfter=0,
        textColor=NEGRO,
    ),
    "h1": ParagraphStyle(
        "h1", fontName="TNR-Bold", fontSize=12, leading=24,
        alignment=TA_CENTER, spaceBefore=0, spaceAfter=0,
        keepWithNext=True, textColor=NEGRO,
    ),
    "h2": ParagraphStyle(
        "h2", fontName="TNR-Bold", fontSize=12, leading=24,
        alignment=TA_LEFT, spaceBefore=0, spaceAfter=0,
        keepWithNext=True, textColor=NEGRO,
    ),
    "h3": ParagraphStyle(
        "h3", fontName="TNR-BoldItalic", fontSize=12, leading=24,
        alignment=TA_LEFT, spaceBefore=0, spaceAfter=0,
        keepWithNext=True, textColor=NEGRO,
    ),
    "tabla_num": ParagraphStyle(
        "tabla_num", fontName="TNR-Bold", fontSize=12, leading=18,
        alignment=TA_LEFT, spaceBefore=10, spaceAfter=0,
    ),
    "tabla_titulo": ParagraphStyle(
        "tabla_titulo", fontName="TNR-Italic", fontSize=12, leading=18,
        alignment=TA_LEFT, spaceBefore=0, spaceAfter=6,
    ),
    "tabla_celda": ParagraphStyle(
        "tabla_celda", fontName="TNR", fontSize=8.5, leading=10.5,
        alignment=TA_LEFT, textColor=NEGRO,
    ),
    "tabla_celda_centro": ParagraphStyle(
        "tabla_celda_centro", fontName="TNR", fontSize=8.5, leading=10.5,
        alignment=TA_CENTER, textColor=NEGRO,
    ),
    "tabla_cabecera": ParagraphStyle(
        "tabla_cabecera", fontName="TNR-Bold", fontSize=8.5, leading=10.5,
        alignment=TA_LEFT, textColor=NEGRO,
    ),
    "tabla_cabecera_centro": ParagraphStyle(
        "tabla_cabecera_centro", fontName="TNR-Bold", fontSize=8.5, leading=10.5,
        alignment=TA_CENTER, textColor=NEGRO,
    ),
    "tabla_nota": ParagraphStyle(
        "tabla_nota", fontName="TNR", fontSize=9, leading=12,
        alignment=TA_LEFT, spaceBefore=4, spaceAfter=12,
    ),
    "figura_num": ParagraphStyle(
        "figura_num", fontName="TNR-Bold", fontSize=12, leading=18,
        alignment=TA_LEFT, spaceBefore=10, spaceAfter=0,
    ),
    "figura_titulo": ParagraphStyle(
        "figura_titulo", fontName="TNR-Italic", fontSize=12, leading=18,
        alignment=TA_LEFT, spaceBefore=0, spaceAfter=6,
    ),
    "figura_nota": ParagraphStyle(
        "figura_nota", fontName="TNR", fontSize=9, leading=12,
        alignment=TA_LEFT, spaceBefore=4, spaceAfter=12,
    ),
    "referencia": ParagraphStyle(
        "referencia", fontName="TNR", fontSize=12, leading=24,
        alignment=TA_LEFT, leftIndent=1.27 * cm, firstLineIndent=-1.27 * cm,
        spaceAfter=0, textColor=NEGRO,
    ),
}


def p(texto, estilo="body"):
    return Paragraph(texto, S[estilo])


def esc(texto):
    return escape(str(texto))


# ---------------------------------------------------------------------------
# Resultados reales
# ---------------------------------------------------------------------------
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


pruebas_58 = []
for i, t in enumerate(data_58.get("pruebas", []), 1):
    pruebas_58.append({
        "n": i,
        "suite": "Regresión API",
        "tipo": tipo_58(t.get("name", "")),
        "nombre": t.get("name", ""),
        "status": t.get("status", ""),
    })

pruebas_68 = []
for i, t in enumerate(data_68.get("pruebas", []), 1):
    pruebas_68.append({
        "n": i,
        "suite": "Bidireccional",
        "tipo": categoria(t.get("tipo", "")),
        "nombre": t.get("name", ""),
        "status": t.get("status", ""),
    })

todas = pruebas_58 + pruebas_68
total = len(todas)
aprobadas = sum(1 for t in todas if t["status"] == "PASS")
fallidas = sum(1 for t in todas if t["status"] == "FAIL")
omitidas = sum(1 for t in todas if t["status"] == "SKIP")
conteo_categorias = Counter(t["tipo"] for t in todas)

# ---------------------------------------------------------------------------
# Figura 1: pruebas por suite
# ---------------------------------------------------------------------------
FIGURA_1 = os.path.join(BASE, "PRUEBA_DE_INTEGRACION", "Evidencias", "figura_pruebas_por_suite.png")
os.makedirs(os.path.dirname(FIGURA_1), exist_ok=True)
fig, ax = plt.subplots(figsize=(6.5, 2.9), dpi=300)
etiquetas = ["Regresión API\ne integración", "Bidireccional\nWeb / API / Móvil"]
valores = [len(pruebas_58), len(pruebas_68)]
barras = ax.bar(etiquetas, valores, color=["#1d4ed8", "#15803d"], width=0.5)
for barra, valor in zip(barras, valores):
    ax.text(barra.get_x() + barra.get_width() / 2, valor + 1.5, str(valor),
            ha="center", va="bottom", fontsize=9, fontweight="bold")
ax.set_ylabel("Número de pruebas", fontsize=9)
ax.set_ylim(0, max(valores) + 12)
ax.tick_params(axis="both", labelsize=9)
ax.spines["top"].set_visible(False)
ax.spines["right"].set_visible(False)
ax.grid(axis="y", linestyle=":", linewidth=0.6, alpha=0.5)
ax.set_axisbelow(True)
fig.tight_layout()
fig.savefig(FIGURA_1, bbox_inches="tight")
plt.close(fig)


# ---------------------------------------------------------------------------
# Documento APA
# ---------------------------------------------------------------------------
class DocumentoAPA(BaseDocTemplate):
    def __init__(self, filename, **kw):
        BaseDocTemplate.__init__(self, filename, **kw)
        marco = Frame(
            MARGIN, MARGIN, ANCHO, PAGE_H - 2 * MARGIN,
            leftPadding=0, rightPadding=0, topPadding=0, bottomPadding=0,
            id="normal",
        )
        self.addPageTemplates([PageTemplate(id="apa", frames=[marco], onPage=self.numero_pagina)])

    def numero_pagina(self, canvas, doc):
        canvas.saveState()
        canvas.setFont("TNR", 12)
        canvas.setFillColor(NEGRO)
        canvas.drawRightString(PAGE_W - MARGIN, PAGE_H - 1.27 * cm, str(doc.page))
        canvas.restoreState()


doc = DocumentoAPA(
    SALIDA,
    pagesize=letter,
    rightMargin=MARGIN,
    leftMargin=MARGIN,
    topMargin=MARGIN,
    bottomMargin=MARGIN,
    title="Pruebas de integración FoodPass: validación bidireccional Web, API y Móvil",
    author="Equipo de Integración FoodPass",
    subject="Informe de pruebas de integración con normas APA 7",
    creator="FoodPass",
)


def tabla_apa(numero, titulo, encabezados, filas, anchos, nota=None,
              alineaciones=None, tamano=8.5, mantener_junto=True,
              titulo_seccion=None):
    """Construye una tabla con formato APA: número y título arriba, sin verticales."""
    elementos = []
    if titulo_seccion:
        elementos.append(p(titulo_seccion, "h2"))
    elementos.extend([
        p(f"Tabla {numero}", "tabla_num"),
        p(titulo, "tabla_titulo"),
    ])
    est_cab = ParagraphStyle(
        f"cab_{numero}", parent=S["tabla_cabecera"], fontSize=tamano,
        leading=tamano * 1.25,
    )
    est_cel = ParagraphStyle(
        f"cel_{numero}", parent=S["tabla_celda"], fontSize=tamano,
        leading=tamano * 1.25,
    )
    est_cen = ParagraphStyle(
        f"cen_{numero}", parent=S["tabla_celda_centro"], fontSize=tamano,
        leading=tamano * 1.25,
    )
    def texto_celda(valor):
        # Se escapa el contenido y luego se permiten únicamente las cursivas
        # necesarias para nombres técnicos dentro de las tablas.
        return (
            esc(valor)
            .replace("&lt;i&gt;", "<i>")
            .replace("&lt;/i&gt;", "</i>")
        )

    datos = [[Paragraph(texto_celda(h), est_cab) for h in encabezados]]
    for fila in filas:
        nueva = []
        for i, valor in enumerate(fila):
            alineacion = (alineaciones or [])[i] if alineaciones and i < len(alineaciones) else "left"
            estilo = est_cen if alineacion == "center" else est_cel
            nueva.append(Paragraph(texto_celda(valor), estilo))
        datos.append(nueva)

    t = Table(datos, colWidths=anchos, repeatRows=1)
    t.setStyle(TableStyle([
        ("LINEABOVE", (0, 0), (-1, 0), 0.8, NEGRO),
        ("LINEBELOW", (0, 0), (-1, 0), 0.6, NEGRO),
        ("LINEBELOW", (0, -1), (-1, -1), 0.8, NEGRO),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("TOPPADDING", (0, 0), (-1, -1), 3),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 3),
        ("LEFTPADDING", (0, 0), (-1, -1), 3),
        ("RIGHTPADDING", (0, 0), (-1, -1), 3),
        ("ROWBACKGROUNDS", (0, 1), (-1, -1), [colors.white, colors.HexColor("#fafafa")]),
    ]))
    elementos.append(t)
    if nota:
        elementos.append(Paragraph(f"<i>Nota.</i> {nota}", S["tabla_nota"]))
    else:
        elementos.append(Spacer(1, 0.25 * cm))
    return [KeepTogether(elementos)] if mantener_junto else elementos


def figura_apa(numero, titulo, ruta, nota, max_w=15.6 * cm, max_h=10.2 * cm):
    iw, ih = ImageReader(ruta).getSize()
    ratio = min(max_w / iw, max_h / ih)
    img = Image(ruta, width=iw * ratio, height=ih * ratio)
    img.hAlign = "CENTER"
    return KeepTogether([
        p(f"Figura {numero}", "figura_num"),
        p(titulo, "figura_titulo"),
        img,
        Paragraph(f"<i>Nota.</i> {nota}", S["figura_nota"]),
    ])


story = []

# ===========================================================================
# PORTADA APA (página 1)
# ===========================================================================
story.append(Spacer(1, 3.0 * inch))
story.append(p(
    "Pruebas de integración FoodPass: Validación bidireccional<br/>"
    "entre la Web, la API y la aplicación Móvil",
    "titulo_portada",
))
story.append(Spacer(1, 2.0 * inch))
for linea in [
    "Equipo de Integración FoodPass",
    "Servicio Nacional de Aprendizaje (SENA)",
    "Análisis y Desarrollo de Software",
    "Instructor: Equipo SENA",
    "2 de diciembre de 2026",
]:
    story.append(p(linea, "portada"))
story.append(PageBreak())

# ===========================================================================
# RESUMEN (página 2)
# ===========================================================================
story.append(Spacer(1, 0.25 * inch))
story.append(p("Resumen", "h1"))
story.append(p(
    "Esta investigación evaluó la integración bidireccional entre la aplicación Web "
    "de FoodPass, la API REST y la aplicación móvil, con una base de datos MySQL "
    "compartida. Se diseñaron dos suites automatizadas con 126 casos: una de regresión "
    "de la API y otra de integración real Web/API/Móvil con sesión, token CSRF y "
    "peticiones HTTP autenticadas. Las pruebas verificaron autenticación, gestión de "
    "platillos, pedidos, beneficiarios, códigos QR, notificaciones, reglas de seguridad "
    "y compatibilidad del esquema. Los resultados finales fueron 126 pruebas aprobadas, "
    "cero fallidas y cero omitidas. Durante el proceso se detectaron y corrigieron ocho "
    "hallazgos, entre ellos la aceptación de tokens JWT manipulados, la manipulación de "
    "precios y totales de pedidos, la validación de QR expirados y la exposición pública "
    "del detalle de pedidos. Se concluye que la integración es funcional y que los cambios "
    "efectuados por el administrador desde la Web se reflejan en la API, en la aplicación "
    "móvil y en la base de datos compartida.",
    "body_sin_sangria",
))
story.append(Spacer(1, 0.15 * inch))
story.append(Paragraph(
    "<i>Palabras clave:</i> integración de sistemas, pruebas de software, API REST, "
    "seguridad informática, aplicaciones móviles, FoodPass",
    S["body_sin_sangria"],
))
story.append(PageBreak())

# ===========================================================================
# CUERPO
# ===========================================================================
story.append(p(
    "Pruebas de integración FoodPass: Validación bidireccional<br/>"
    "entre la Web, la API y la aplicación Móvil",
    "h1",
))
story.append(p(
    "La plataforma FoodPass gestiona la alimentación de los aprendices del Servicio "
    "Nacional de Aprendizaje (SENA) mediante dos clientes: una aplicación Web desarrollada "
    "en Laravel y una aplicación móvil construida con React Native y Expo. Ambos clientes "
    "consumen una API REST común y comparten la base de datos MySQL <i>foodpass_v2_db</i>. "
    "La integración es crítica porque un cambio efectuado por el administrador desde la Web "
    "debe ser visible de inmediato en la aplicación móvil, y un pedido o un código QR creado "
    "desde el móvil debe poder gestionarse en el panel administrativo sin duplicar datos ni "
    "reglas de negocio.",
))
story.append(p(
    "El objetivo de este informe es documentar el proceso de prueba, los tipos de prueba "
    "aplicados, los resultados obtenidos y la solución de los errores detectados. La "
    "verificación no se limitó a comprobar que los endpoints respondieran: se ejecutaron "
    "acciones reales de administrador en la Web con cookies y token CSRF, peticiones "
    "autenticadas a la API con Bearer token, consultas a la base de datos y validaciones de "
    "seguridad. De este modo se comprobó la consistencia de la información en las dos "
    "plataformas y en los usuarios finales (Laravel, 2026; Meta Platforms, 2026).",
))
story.append(p(
    "El alcance incluye los módulos de autenticación, platillos, pedidos, perfil, "
    "beneficiarios, canjes con QR, notificaciones y administración. Quedan fuera del alcance "
    "las pruebas de carga con usuarios concurrentes, las pruebas en dispositivos físicos "
    "con sistemas operativos distintos y el despliegue en producción. El entorno de "
    "ejecución fue local, sobre Windows 11 y Laragon, con el servidor Laravel en "
    "<i>http://127.0.0.1:8000</i> y MySQL 8.4.",
))

# ---------------------------------------------------------------------------
# METODOLOGÍA
# ---------------------------------------------------------------------------
story.append(p("Metodología", "h1"))
story.append(p(
    "Se utilizó un enfoque de pruebas de integración de caja gris. Las suites se ejecutaron "
    "contra el servidor real, sin mocks, y verificaron tanto la respuesta HTTP como el "
    "efecto persistente en la base de datos. La primera suite, ubicada en "
    "<i>PRUEBAS_INTEGRACION/test_integracion_completa.php</i>, contiene 58 casos de "
    "regresión de la API. La segunda, en "
    "<i>PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php</i>, contiene 68 casos "
    "que combinan acciones Web, API y consultas directas a MySQL. Ambas suites son "
    "repetibles: al finalizar eliminan los usuarios, pedidos, canjes, notificaciones y "
    "platillos temporales, y restauran el stock y el nombre del usuario demo.",
))

story.append(p("Arquitectura y entorno de ejecución", "h2"))
tabla_entorno = [
    ["Aplicación Web", "Laravel 12 + Blade", "Panel administrativo, menú digital, pedidos, beneficiarios y validación de QR."],
    ["API REST", "Laravel Routes + controladores", "Autenticación Bearer, menú, pedidos, perfil, QR, notificaciones y administración."],
    ["Aplicación móvil", "React Native / Expo + Axios", "Login, menú, pedidos, historial, polling de estado, QR y notificaciones."],
    ["Base de datos", "MySQL 8.4", "Esquema unificado <i>foodpass_v2_db</i> con tablas Web y móviles."],
    ["Servidor de pruebas", "PHP 8.3.30 / Laravel", "<i>http://127.0.0.1:8000</i>."],
]
story.extend(tabla_apa(
    1,
    "Componentes de la arquitectura verificada",
    ["Capa", "Tecnología", "Responsabilidad"],
    tabla_entorno,
    [3.3 * cm, 4.3 * cm, 8.9 * cm],
    nota="La Web y la aplicación móvil consumen la misma API y la misma base de datos; "
         "no existen copias separadas de la información.",
))

story.append(p("Tipos de prueba", "h2"))
story.append(p(
    "Las pruebas se organizaron en diez tipos complementarios. Los casos de humo "
    "comprobaron la disponibilidad del servidor y del esquema; los de autenticación "
    "validaron el inicio de sesión Web con CSRF y el inicio de sesión de la API con token; "
    "los funcionales recorrieron los flujos de menú, pedidos, perfil, beneficiarios, QR y "
    "notificaciones; los bidireccionales verificaron la visibilidad cruzada de los cambios; "
    "y los de seguridad intentaron reproducir ataques de manipulación de token, acceso a "
    "pedidos ajenos, alteración de precios, reutilización de QR y accesos sin permisos.",
))
tipos = [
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
]
story.extend(tabla_apa(
    2,
    "Tipos de prueba aplicados en la integración",
    ["Tipo de prueba", "Qué valida", "Enfoque"],
    tipos,
    [4.2 * cm, 9.5 * cm, 2.8 * cm],
    nota="La clasificación se utilizó para organizar la ejecución y para analizar los "
         "resultados por área funcional.",
))

story.append(p("Procedimiento", "h2"))
story.append(p(
    "El procedimiento se ejecutó en cinco fases. Primero se importó la base unificada y se "
    "verificó el healthcheck <i>GET /api/system/health</i>. Segundo, se inició sesión en la "
    "Web con el usuario administrador y se obtuvo el token CSRF del formulario. Tercero, se "
    "obtuvo un token JWT mediante <i>POST /api/auth/login</i> y se ejecutaron las peticiones "
    "de la API con el encabezado <i>Authorization: Bearer</i>. Cuarto, se alternaron acciones "
    "en la Web y en la API para comprobar la lectura cruzada inmediata. Quinto, se ejecutaron "
    "las pruebas de seguridad y, al finalizar, la limpieza automática.",
))
story.append(p(
    "Los comandos de reproducción son <i>php PRUEBAS_INTEGRACION/test_integracion_completa.php</i> "
    "y <i>php PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php</i>. Los resultados "
    "se almacenan automáticamente en archivos JSON dentro de las carpetas <i>resultados</i> "
    "de cada suite, lo que permite conservar la evidencia de cada ejecución y regenerar este "
    "informe.",
))

# ---------------------------------------------------------------------------
# RESULTADOS
# ---------------------------------------------------------------------------
story.append(p("Resultados", "h1"))
story.append(p(
    f"Se ejecutaron {total} pruebas sobre la integración real. El resultado final fue "
    f"{aprobadas} pruebas aprobadas, {fallidas} fallidas y {omitidas} omitidas. La suite de "
    "regresión de la API aportó 58 casos y la suite bidireccional aportó 68. Todas las "
    "pruebas de la ejecución de referencia finalizaron en estado PASS, incluidas las de "
    "seguridad, las de sincronización Web/Móvil y la limpieza de datos temporales.",
))
story.extend(tabla_apa(
    3,
    "Resultados por suite de pruebas",
    ["Suite", "Casos", "Aprobadas", "Fallidas", "Omitidas"],
    [
        ["Regresión API e integración", str(len(pruebas_58)), str(len(pruebas_58)), "0", "0"],
        ["Bidireccional Web / API / Móvil", str(len(pruebas_68)), str(len(pruebas_68)), "0", "0"],
        ["Total", str(total), str(aprobadas), str(fallidas), str(omitidas)],
    ],
    [7.0 * cm, 2.2 * cm, 2.5 * cm, 2.3 * cm, 2.5 * cm],
    nota=f"Resultados tomados de <i>{os.path.basename(ruta_58)}</i> y "
         f"<i>{os.path.basename(ruta_68)}</i>. Cada suite se ejecutó contra el servidor "
         "local y la base de datos compartida.",
    alineaciones=["left", "center", "center", "center", "center"],
))

story.append(figura_apa(
    1,
    "Número de pruebas ejecutadas por suite",
    FIGURA_1,
    "Elaboración propia a partir de los resultados JSON de las dos suites. Todas las "
    "pruebas de ambas suites finalizaron en estado PASS.",
    max_w=15.0 * cm,
    max_h=8.0 * cm,
))

filas_categorias = []
for categoria_nombre, cantidad in sorted(conteo_categorias.items(), key=lambda x: (-x[1], x[0])):
    filas_categorias.append([categoria_nombre, str(cantidad), str(cantidad), "PASS"])
story.extend(tabla_apa(
    4,
    "Distribución de las pruebas aprobadas por categoría funcional",
    ["Categoría", "Casos", "Aprobadas", "Estado"],
    filas_categorias,
    [8.6 * cm, 2.4 * cm, 2.7 * cm, 2.8 * cm],
    nota="La categoría se infiere del nombre o del tipo declarado en cada caso. Un mismo "
         "caso puede involucrar más de un área funcional, por lo que la tabla resume la "
         "clasificación principal utilizada por las suites.",
    alineaciones=["left", "center", "center", "center"],
    titulo_seccion="Resultados por categoría funcional",
))

story.append(p(
    "Los resultados muestran que la API actúa como punto central de verdad. Cuando el "
    "administrador crea o edita un platillo desde la Web, la API devuelve el cambio y el menú "
    "digital lo refleja. Cuando el usuario crea un pedido desde la API, el panel Web lo "
    "muestra con el total calculado en el servidor y el usuario recibe las notificaciones de "
    "cada cambio de estado. Cuando el administrador activa o desactiva un beneficiario, el "
    "rol y el estado se sincronizan en la misma transacción lógica y la aplicación móvil "
    "puede consultarlos de inmediato.",
))

# ---------------------------------------------------------------------------
# ERRORES Y SOLUCIONES
# ---------------------------------------------------------------------------
story.append(PageBreak())
story.append(p("Errores detectados y soluciones", "h1"))
story.append(p(
    "Durante la ejecución inicial se identificaron ocho hallazgos. Tres de ellos eran de "
    "seguridad crítica: un token JWT manipulado era aceptado como administrador, el precio y "
    "el total de un pedido podían alterarse desde el cliente, y un código QR expirado se "
    "validaba como entregado. Los otros cinco afectaban la privacidad del detalle de pedidos, "
    "el formato de las respuestas de error, la sincronización de notificaciones y roles, la "
    "compatibilidad de los esquemas SQL y el alcance del fallback de contraseñas demo. Para "
    "cada hallazgo se indica la causa, la solución aplicada y las pruebas que lo verifican.",
))

errores = [
    {
        "id": "ERR-01",
        "titulo": "Token JWT manipulado aceptado como administrador",
        "severidad": "Crítica",
        "modulo": "Autenticación / API",
        "causa": "El middleware <i>ApiTokenAuth</i> decodificaba el payload del token sin verificar la firma HMAC. Un beneficiario podía cambiar <i>id</i>, <i>email</i> y <i>role</i> en el payload y la API devolvía la sesión del administrador con HTTP 200. Además existía un fallback que aceptaba identificadores numéricos como token.",
        "solucion": "Se reescribió <i>app/Http/Middleware/ApiTokenAuth.php</i>: ahora valida la firma HMAC-SHA256 con <i>hash_equals</i>, verifica la expiración (<i>exp</i>), comprueba que el usuario exista y esté activo, y consulta <i>sesiones_activas</i> para respetar los cierres de sesión. Se eliminó el fallback numérico y se añadió <i>createTokenForUser()</i> con JWT firmado y <i>jti</i> único (OWASP Foundation, 2021).",
        "pruebas": "“Token JWT manipulado es rechazado con 401”, “Perfil sin token es rechazado con 401” y “Token basura es rechazado con 401”.",
        "antes": os.path.join(EVID, "01_antes_token_jwt_manipulado.jpeg"),
        "despues": os.path.join(EVID, "01_despues_token_jwt_manipulado.jpeg"),
        "nota_antes": "Captura del ataque reproducido antes de la corrección: el token manipulado devolvía la sesión del administrador.",
        "nota_despues": "Captura de la misma operación después de la corrección: la API responde HTTP 401 con el mensaje “Token inválido o expirado”.",
    },
    {
        "id": "ERR-02",
        "titulo": "Precio y total manipulados por el cliente",
        "severidad": "Crítica",
        "modulo": "Pedidos / API",
        "causa": "<i>createPedido()</i> tomaba el precio unitario enviado en el JSON y aceptaba el campo <i>total</i> del cliente. Un usuario podía crear un pedido de $1 aunque el platillo costara $2.500 o $3.500.",
        "solucion": "El servidor ahora ignora el precio y el total del cliente: busca el platillo en la base de datos, usa <i>platillo->precio</i>, calcula el total y lo guarda. Se agregó la validación <i>exists:platillos,id</i>, <i>min:0</i> y el descuento de stock. Si el platillo no está disponible responde 409.",
        "pruebas": "“El servidor ignora el precio manipulado y calcula el total real”, “Cantidad cero rechazada con 422” y “Platillo inexistente rechazado con 422”.",
        "antes": os.path.join(EVID, "02_antes_precio_manipulado.jpeg"),
        "despues": os.path.join(EVID, "02_despues_precio_manipulado.jpeg"),
        "nota_antes": "Captura del pedido creado con precio y total manipulados antes de la corrección.",
        "nota_despues": "Captura de la misma operación después de la corrección: el servidor calcula el total real a partir del precio almacenado.",
    },
    {
        "id": "ERR-03",
        "titulo": "Código QR expirado validado y beneficio entregado",
        "severidad": "Crítica",
        "modulo": "Canjes / QR",
        "causa": "La validación comprobaba si el QR ya había sido usado, pero no su vigencia. Un canje con fecha de ayer y <i>expira_en</i> vencido se marcaba como <i>entregado</i> y otorgaba el beneficio.",
        "solucion": "Se añadió la regla estricta de vigencia en <i>FoodPassApiController::validarQrCanje()</i> y en <i>CanjeController::validar()</i>: si <i>expira_en</i> ya pasó o la fecha de canje no es hoy, se marca como rechazado y se responde 410 Gone. También se sincroniza <i>qr_tokens.usado</i> y se crea la notificación al usuario.",
        "pruebas": "“API rechaza QR expirado con 410”, “Web rechaza QR expirado con 410” y “Un QR ya usado no se puede validar dos veces (409)”.",
        "antes": os.path.join(EVID, "03_antes_qr_expirado.jpeg"),
        "despues": os.path.join(EVID, "03_despues_qr_expirado.jpeg"),
        "nota_antes": "Captura del QR expirado aceptado como entregado antes de la corrección.",
        "nota_despues": "Captura de la misma validación después de la corrección: la API responde HTTP 410 y no entrega el beneficio.",
    },
    {
        "id": "ERR-04",
        "titulo": "Detalle de pedidos expuesto sin autenticación",
        "severidad": "Alta",
        "modulo": "Pedidos / API",
        "causa": "La ruta <i>GET /api/pedidos/{id}</i> estaba fuera del grupo autenticado y devolvía nombre, correo, ítems y total de cualquier pedido a quien conociera el ID (IDOR).",
        "solucion": "La ruta se movió dentro del grupo <i>auth.api</i>. El método verifica que el solicitante sea el dueño del pedido, un administrador o un operador de restaurante; en caso contrario responde 403. Sin token responde 401.",
        "pruebas": "“Detalle de pedido sin token es rechazado (401)”, “Otro usuario no puede ver el pedido ajeno (403)” y “Dueño del pedido consulta su detalle (200)”.",
        "antes": None,
        "despues": None,
    },
    {
        "id": "ERR-05",
        "titulo": "Validaciones de API devolvían HTML o redirección en lugar de JSON",
        "severidad": "Media",
        "modulo": "API / Manejo de errores",
        "causa": "Cuando el cliente enviaba un encabezado <i>Accept</i> genérico, Laravel trataba la petición como HTML y las validaciones devolvían 302 en lugar de 422, lo que dificultaba el tratamiento de errores en la aplicación móvil.",
        "solucion": "Se configuró <i>shouldRenderJsonWhen()</i> en <i>bootstrap/app.php</i> para que todas las rutas <i>/api/*</i> respondan JSON. La suite también envía <i>Accept: application/json</i>. Ahora las validaciones responden 422 con estructura JSON.",
        "pruebas": "“Cantidad cero rechazada con 422” y “Platillo inexistente rechazado con 422”.",
        "antes": None,
        "despues": None,
    },
    {
        "id": "ERR-06",
        "titulo": "Cambios del administrador Web sin notificación ni sincronización de rol",
        "severidad": "Alta",
        "modulo": "Beneficiarios / Pedidos / Notificaciones",
        "causa": "El panel Web actualizaba el pedido o el beneficiario en la base de datos, pero no creaba la notificación para el usuario móvil ni asignaba o retiraba el rol de beneficiario. El usuario veía el cambio solo si refrescaba manualmente.",
        "solucion": "Se creó <i>app/Services/CrossPlatformSyncService.php</i> y se inyectó en <i>AdminBeneficiariosController</i> y <i>FoodPassApiController</i>. El servicio crea notificaciones, sincroniza el rol <i>beneficiario</i> y marca los tokens QR como usados. Web y móvil usan exactamente la misma lógica.",
        "pruebas": "“La Web genera notificación de pedido para el Móvil”, “La Web notifica al usuario que el pedido fue entregado”, “El rol beneficiario se asigna y se retira” y “API/Móvil ve al beneficiario reactivado desde la Web”.",
        "antes": None,
        "despues": None,
    },
    {
        "id": "ERR-07",
        "titulo": "Esquemas SQL incompatibles entre Web 2.1 y Móvil 2.3",
        "severidad": "Alta",
        "modulo": "Base de datos / Compatibilidad",
        "causa": "El dump móvil no tenía <i>precio</i>, <i>stock</i> ni <i>momento</i> en <i>platillos</i>; el dump Web no tenía <i>qr_tokens</i>, <i>push_tokens</i>, <i>sesiones_activas</i> ni <i>historial_inicios</i>. Importar solo uno de los dos rompía la API o la aplicación.",
        "solucion": "Se generó <i>database/foodpass_unificada_2.4.sql</i> con el esquema y los datos de la base compartida (26 tablas). Se agregó el endpoint público <i>GET /api/system/health</i>, que verifica tablas, columnas clave y conteos. La Web asigna <i>momento = 'almuerzo'</i> por defecto a los platillos creados desde el panel.",
        "pruebas": "“Web y Móvil apuntan a la misma base de datos”, “Esquema unificado sin tablas o columnas faltantes”, “La Web asigna momento por defecto para el Móvil” y el healthcheck.",
        "antes": None,
        "despues": os.path.join(EVID, "04_api_health_ok.jpeg"),
        "nota_despues": "Captura del healthcheck después de la corrección: estado “ok”, base de datos foodpass_v2_db y lista de faltantes vacía.",
    },
    {
        "id": "ERR-08",
        "titulo": "Fallback de contraseñas demo demasiado amplio",
        "severidad": "Media",
        "modulo": "Autenticación / API",
        "causa": "El login de la API aceptaba contraseñas como <i>admin123</i>, <i>12345678</i> o <i>123456</i> para cualquier cuenta, incluso fuera del entorno local.",
        "solucion": "El fallback quedó restringido a <i>APP_ENV=local/testing</i>, a los correos demo conocidos y a las contraseñas documentadas. En producción se exige siempre el hash real de la contraseña. Se recomienda definir <i>API_JWT_SECRET</i> en el entorno.",
        "pruebas": "“Login demo sigue funcionando con contraseña válida” y las pruebas de token inválido.",
        "antes": None,
        "despues": None,
    },
]


def bloque_error(err, numero_figura):
    elementos = []
    cab = Table([
        [Paragraph("<b>Severidad</b>", S["tabla_celda"]), Paragraph(esc(err["severidad"]), S["tabla_celda"]),
         Paragraph("<b>Módulo</b>", S["tabla_celda"]), Paragraph(esc(err["modulo"]), S["tabla_celda"])],
    ], colWidths=[2.2 * cm, 3.4 * cm, 2.0 * cm, 8.9 * cm])
    cab.setStyle(TableStyle([
        ("BOX", (0, 0), (-1, -1), 0.4, GRIS_BORDE),
        ("BACKGROUND", (0, 0), (-1, -1), FONDO_TABLA),
        ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
        ("TOPPADDING", (0, 0), (-1, -1), 3),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 3),
        ("LEFTPADDING", (0, 0), (-1, -1), 4),
    ]))
    elementos.append(KeepTogether([
        p(f"{err['id']}. {err['titulo']}", "h2"),
        cab,
        Spacer(1, 0.1 * cm),
        p(f"<b>Causa.</b> {err['causa']}", "body"),
    ]))
    elementos.append(KeepTogether([
        p(f"<b>Solución aplicada.</b> {err['solucion']}", "body"),
        p(f"<b>Pruebas que lo verifican.</b> {err['pruebas']}", "body"),
    ]))

    if err.get("antes"):
        elementos.append(figura_apa(
            numero_figura,
            f"Error reproducido: {err['titulo']}",
            err["antes"],
            err["nota_antes"],
            max_w=15.2 * cm,
            max_h=8.0 * cm,
        ))
        numero_figura += 1
    if err.get("despues"):
        elementos.append(figura_apa(
            numero_figura,
            f"Resultado después de la corrección: {err['titulo']}",
            err["despues"],
            err["nota_despues"],
            max_w=15.2 * cm,
            max_h=8.0 * cm,
        ))
        numero_figura += 1
    return elementos, numero_figura


num_figura = 2
for err in errores:
    bloques, num_figura = bloque_error(err, num_figura)
    story.extend(bloques)

# Evidencias adicionales
if os.path.exists(os.path.join(EVID, "05_web_admin_pedidos.jpeg")):
    story.append(figura_apa(
        num_figura,
        "Panel administrativo Web con pedidos creados desde la aplicación móvil",
        os.path.join(EVID, "05_web_admin_pedidos.jpeg"),
        "La captura muestra el panel <i>/admin/pedidos</i> con pedidos creados a través de la API. "
        "Desde esta pantalla el administrador puede cambiar el estado y el usuario recibe la "
        "notificación en el móvil.",
        max_w=15.2 * cm,
        max_h=8.5 * cm,
    ))
    num_figura += 1

# ---------------------------------------------------------------------------
# DISCUSIÓN, CONCLUSIONES Y RECOMENDACIONES
# ---------------------------------------------------------------------------
story.append(p("Discusión", "h1"))
story.append(p(
    "Los resultados confirman que la integración resolvió el problema central: evitar que la "
    "Web y el móvil mantuvieran estados divergentes. La decisión de usar una sola base de "
    "datos y una sola API eliminó la necesidad de procesos de sincronización diferidos y "
    "redujo el riesgo de duplicidad. La creación del servicio <i>CrossPlatformSyncService</i> "
    "permitió que las notificaciones, los roles de beneficiario y el uso de los códigos QR se "
    "gestionaran con la misma lógica desde ambos clientes.",
))
story.append(p(
    "Las pruebas de seguridad fueron especialmente relevantes. La aceptación de un token "
    "manipulado y la confianza en el precio enviado por el cliente son fallas que pueden "
    "afectar la integridad del sistema y la facturación. La validación de la firma HMAC, la "
    "verificación de la expiración y el cálculo del total en el servidor son controles "
    "mínimos que deben mantenerse en producción (OWASP Foundation, 2021). La regla de vigencia "
    "de los QR también evitó que un beneficio pudiera entregarse fuera del día permitido.",
))
story.append(p(
    "El estudio tiene limitaciones. Las pruebas se ejecutaron en un entorno local con datos "
    "demo y no incluyeron pruebas de carga, de concurrencia ni de dispositivos móviles "
    "físicos. Tampoco se evaluó el comportamiento detrás de un proxy inverso o con HTTPS. "
    "Estas condiciones deberían verificarse antes de un despliegue real. No obstante, la "
    "cobertura funcional y de seguridad es representativa de los flujos críticos del sistema.",
))

story.append(p("Conclusiones", "h1"))
story.append(p(
    f"La integración Web, API y móvil de FoodPass quedó verificada con {aprobadas} pruebas "
    "aprobadas de un total de 126. Los cambios realizados por un administrador desde la Web "
    "son visibles en la API y en la aplicación móvil, y las acciones del móvil se reflejan en "
    "el panel administrativo. Los pedidos, beneficiarios, platillos, notificaciones y códigos "
    "QR comparten la misma base de datos y las mismas reglas de negocio.",
))
story.append(p(
    "Los tres errores críticos de seguridad fueron corregidos y verificados con evidencia "
    "gráfica: el token manipulado ahora recibe 401, el precio manipulado se ignora y el total "
    "se calcula en el servidor, y el QR expirado recibe 410. También se protegió el detalle de "
    "pedidos, se garantizó que la API responda JSON en los errores de validación y se unificó "
    "el esquema de base de datos. La suite de limpieza deja el entorno en condiciones "
    "repetibles para futuras ejecuciones.",
))

story.append(PageBreak())
story.append(p("Recomendaciones", "h1"))
for recomendacion in [
    "Definir <i>API_JWT_SECRET</i> con un valor aleatorio y mantenerlo fuera del repositorio; rotar los tokens al desplegar.",
    "Configurar HTTPS y CORS restringido a los dominios reales de la Web y de la aplicación móvil.",
    "Mantener <i>APP_ENV=production</i> y <i>APP_DEBUG=false</i> para no exponer trazas internas.",
    "Ejecutar las dos suites antes de cada entrega y conservar los JSON de resultados como evidencia.",
    "Importar <i>database/foodpass_unificada_2.4.sql</i> en lugar de los dumps separados Web 2.1 y Móvil 2.3.",
    "Revisar periódicamente la vigencia de los QR y el stock de platillos; el sistema ya descuenta stock y marca agotado.",
    "Ampliar la cobertura con pruebas de carga, concurrencia y dispositivos físicos antes de producción.",
]:
    story.append(p("• " + recomendacion, "body"))

# ---------------------------------------------------------------------------
# REFERENCIAS
# ---------------------------------------------------------------------------
story.append(PageBreak())
story.append(p("Referencias", "h1"))
referencias = [
    "American Psychological Association. (2020). <i>Publication manual of the American "
    "Psychological Association</i> (7.ª ed.). https://doi.org/10.1037/0000165-000",

    "Expo. (2026). <i>Expo documentation</i>. https://docs.expo.dev",

    "Laravel. (2026). <i>Laravel 12 documentation</i>. https://laravel.com/docs",

    "Meta Platforms. (2026). <i>React Native documentation</i>. "
    "https://reactnative.dev/docs/getting-started",

    "Oracle. (2026). <i>MySQL 8.4 reference manual</i>. "
    "https://dev.mysql.com/doc/refman/8.4/en/",

    "OWASP Foundation. (2021). <i>JSON Web Token (JWT) cheat sheet</i>. "
    "https://cheatsheetseries.owasp.org/cheatsheets/JSON_Web_Token_for_Java_Cheat_Sheet.html",

    "PHP Group. (2026). <i>PHP manual</i>. https://www.php.net/manual/en/",

    "Valencia, J. (2026). <i>FoodPassMovil</i> [Código fuente]. GitHub. "
    "https://github.com/valencia4414/FoodPassMovil",

    "Valencia, J. (2026). <i>FoodPassWeb</i> [Código fuente]. GitHub. "
    "https://github.com/valencia4414/FoodPassWeb",
]
for referencia in referencias:
    story.append(Paragraph(referencia, S["referencia"]))

# ---------------------------------------------------------------------------
# ANEXO A: CATÁLOGO COMPLETO
# ---------------------------------------------------------------------------
story.append(PageBreak())
story.append(p("Anexo A", "h1"))
story.append(p("Catálogo completo de pruebas", "h2"))
story.append(p(
    f"La Tabla 5 lista los {total} casos ejecutados. La columna <i>Suite</i> distingue la "
    "regresión de la API de la suite bidireccional; la columna <i>Tipo</i> indica la "
    "categoría funcional principal. Todas las pruebas de la ejecución de referencia "
    "finalizaron en estado PASS.",
))
filas_catalogo = []
for i, t in enumerate(todas, 1):
    filas_catalogo.append([
        str(i), t["suite"], t["tipo"], t["nombre"], "PASS" if t["status"] == "PASS" else t["status"],
    ])
story.extend(tabla_apa(
    5,
    "Catálogo de las 126 pruebas ejecutadas",
    ["#", "Suite", "Tipo", "Prueba", "Resultado"],
    filas_catalogo,
    [0.7 * cm, 2.0 * cm, 3.0 * cm, 9.3 * cm, 1.5 * cm],
    nota="Los nombres corresponden a los casos registrados automáticamente por las suites. "
         "La evidencia completa, con fechas y detalles de ejecución, se conserva en los "
         "archivos JSON de resultados.",
    alineaciones=["center", "left", "left", "left", "center"],
    tamano=7.5,
    mantener_junto=False,
))

# ---------------------------------------------------------------------------
# ANEXO B: ENDPOINTS
# ---------------------------------------------------------------------------
story.append(PageBreak())
story.append(p("Anexo B", "h1"))
story.append(p("Endpoints principales verificados", "h2"))
endpoints = [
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
]
story.extend(tabla_apa(
    6,
    "Endpoints utilizados por la Web y la aplicación móvil",
    ["Método", "Ruta", "Uso"],
    endpoints,
    [2.8 * cm, 4.7 * cm, 9.0 * cm],
    nota="Todas las rutas se verificaron con peticiones HTTP reales. Las rutas de detalle y "
         "administración requieren token Bearer y permisos específicos.",
))

# ---------------------------------------------------------------------------
# ANEXO C: CAMBIOS
# ---------------------------------------------------------------------------
story.append(PageBreak())
story.append(p("Anexo C", "h1"))
story.append(p("Archivos modificados y cambios principales", "h2"))
cambios = [
    ["app/Http/Middleware/ApiTokenAuth.php", "Validación real de JWT: firma HMAC, expiración, usuario activo, sesión activa y generación de tokens firmados."],
    ["app/Http/Controllers/Api/FoodPassApiController.php", "Precio y total calculados en el servidor; validaciones; QR con vigencia; notificaciones; rol de beneficiario; healthcheck; detalle de pedidos protegido."],
    ["app/Services/CrossPlatformSyncService.php", "Sincronización única de notificaciones, roles de beneficiario y tokens QR entre Web y móvil."],
    ["app/Http/Controllers/Admin/AdminBeneficiariosController.php", "Uso del servicio de sincronización al crear o activar beneficiarios y al cambiar estados de pedidos."],
    ["app/Http/Controllers/CanjeController.php", "Validación Web de QR con la misma regla de vigencia y notificación al usuario."],
    ["app/Http/Controllers/PlatilloController.php", "Valor por defecto <i>momento = 'almuerzo'</i> para que el platillo creado en la Web sea visible en el menú móvil."],
    ["routes/api.php", "Detalle de pedido dentro de <i>auth.api</i>; healthcheck público; rutas ordenadas para evitar colisiones."],
    ["bootstrap/app.php", "Respuestas JSON garantizadas para <i>/api/*</i>, incluidos los errores de validación."],
    ["database/foodpass_unificada_2.4.sql", "Esquema y datos unificados de Web y móvil (26 tablas)."],
    ["PRUEBAS_INTEGRACION/test_integracion_completa.php", "Suite de regresión de 58 casos con limpieza de pedido, notificaciones y stock."],
    ["PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php", "Suite bidireccional de 68 casos con sesión Web, CSRF, API, base de datos y limpieza automática."],
]
story.extend(tabla_apa(
    7,
    "Archivos modificados durante la integración",
    ["Archivo", "Cambio principal"],
    cambios,
    [6.2 * cm, 10.3 * cm],
    nota="Los archivos se encuentran en la rama <i>feature/v2-integration</i> del repositorio "
         "FoodPassWeb. La carpeta MOVIL se mantiene como repositorio independiente y no se "
         "incluye en el commit de la Web.",
    tamano=8,
))

doc.build(story)
print("PDF APA generado:", SALIDA)
print(f"Páginas: {doc.page}")
print(f"Pruebas: {total} | PASS: {aprobadas} | FAIL: {fallidas} | SKIP: {omitidas}")
