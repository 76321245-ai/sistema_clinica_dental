const API_REPORTES = "/api/reportes";

const selectorTipo = document.querySelectorAll("#selectorTipoReporte .pill-btn");
const periodoRapido = document.getElementById("periodoRapido");
const fechaInicio = document.getElementById("fechaInicio");
const fechaFin = document.getElementById("fechaFin");
const formatoReporte = document.getElementById("formatoReporte");
const btnGenerarReporte = document.getElementById("btnGenerarReporte");
const btnExportarPdf = document.getElementById("btnExportarPdf");
const resumenReporte = document.getElementById("resumenReporte");
const panelDesgloseMetodos = document.getElementById("panelDesgloseMetodos");
const contenidoDesgloseMetodos = document.getElementById("contenidoDesgloseMetodos");
const theadReporte = document.getElementById("theadReporte");
const tbodyReporte = document.getElementById("tbodyReporte");
const alertaReporte = document.getElementById("alertaReporte");

let tipoActual = "pacientes";

function mostrarAlertaRep(msg, tipo = "error") {
    if (!alertaReporte) return;
    alertaReporte.textContent = msg;
    alertaReporte.className = `inline-alert ${tipo}`;
}

function ocultarAlertaRep() {
    if (!alertaReporte) return;
    alertaReporte.className = "inline-alert";
    alertaReporte.textContent = "";
}

function formatearFechaLocal(d) {
    return UI.html`${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
}

function aplicarPeriodoRapido(valor) {
    const hoy = new Date();
    if (valor === "todo") {
        fechaInicio.value = "";
        fechaFin.value = "";
    } else if (valor === "hoy") {
        const f = formatearFechaLocal(hoy);
        fechaInicio.value = f;
        fechaFin.value = f;
    } else if (valor === "mes") {
        const inicio = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
        const fin = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 0);
        fechaInicio.value = formatearFechaLocal(inicio);
        fechaFin.value = formatearFechaLocal(fin);
    } else if (valor === "anio") {
        fechaInicio.value = `${hoy.getFullYear()}-01-01`;
        fechaFin.value = `${hoy.getFullYear()}-12-31`;
    } else if (valor === "anio_2025") {
        fechaInicio.value = "2025-01-01";
        fechaFin.value = "2025-12-31";
    }
}

selectorTipo.forEach(btn => {
    btn.addEventListener("click", () => {
        selectorTipo.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        tipoActual = btn.getAttribute("data-tipo");
        cargarReporte();
    });
});

periodoRapido.addEventListener("change", function () {
    aplicarPeriodoRapido(this.value);
    if (this.value !== "personalizado") {
        cargarReporte();
    }
});

[fechaInicio, fechaFin].forEach(el => {
    el.addEventListener("change", () => {
        periodoRapido.value = "personalizado";
    });
});

function construirQueryParams() {
    const params = new URLSearchParams();
    if (fechaInicio.value) params.append("fecha_inicio", fechaInicio.value);
    if (fechaFin.value) params.append("fecha_fin", fechaFin.value);
    return params;
}

function validarRangoFechas() {
    ocultarAlertaRep();
    if (fechaInicio.value && fechaFin.value && fechaFin.value < fechaInicio.value) {
        mostrarAlertaRep("La fecha final debe ser mayor o igual a la fecha inicial.");
        return false;
    }
    return true;
}

async function cargarReporte() {
    if (!validarRangoFechas()) return;

    const params = construirQueryParams();
    const url = `${API_REPORTES}/${tipoActual}${params.toString() ? "?" + params.toString() : ""}`;

    btnGenerarReporte.disabled = true;
    btnGenerarReporte.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Generando...';

    try {
        const res = await fetch(url);
        const data = await res.json();

        if (!res.ok) {
            const msg = data.errors
                ? Object.values(data.errors).flat().join(" ")
                : (data.message || "Error al generar el reporte.");
            mostrarAlertaRep(msg);
            return;
        }

        renderizarReporte(data);
    } catch (err) {
        console.error(err);
        mostrarAlertaRep("Error de conexión al consultar los reportes.");
    } finally {
        btnGenerarReporte.disabled = false;
        btnGenerarReporte.innerHTML = '<i class="fa-solid fa-play"></i> Generar';
    }
}

function renderizarReporte(data) {
    const r = data.resumen || {};
    const filas = data.registros || [];

    panelDesgloseMetodos.style.display = "none";

    if (data.tipo === "pacientes") {
        resumenReporte.innerHTML = UI.html`
            <div class="report-kpi-card">
                <div class="report-kpi-label">Total Pacientes en Periodo</div>
                <div class="report-kpi-value" style="color: #2563eb;">${r.total_pacientes ?? 0}</div>
            </div>
            <div class="report-kpi-card">
                <div class="report-kpi-label">Con Correo Registrado</div>
                <div class="report-kpi-value" style="color: #10b981;">${r.con_correo ?? 0}</div>
            </div>
            <div class="report-kpi-card">
                <div class="report-kpi-label">Citas en el Periodo</div>
                <div class="report-kpi-value" style="color: #8b5cf6;">${r.total_citas_periodo ?? 0}</div>
            </div>
        `;

        theadReporte.innerHTML = UI.html`
            <tr>
                <th>ID</th>
                <th>Nombre del Paciente</th>
                <th>DNI</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Correo</th>
                <th>Citas en Periodo</th>
            </tr>
        `;

        tbodyReporte.innerHTML = filas.length ? filas.map(p => UI.html`
            <tr>
                <td><strong>#${p.idpaciente}</strong></td>
                <td><strong>${p.nompaciente}</strong></td>
                <td>${p.dni ?? p.Dni ?? "-"}</td>
                <td>${p.telefono ?? "-"}</td>
                <td>${p.direccion ?? "-"}</td>
                <td>${p.correo ?? "-"}</td>
                <td><span class="status-pill confirmada">${p.citas_count ?? 0} cita(s)</span></td>
            </tr>
        `).join("") : `<tr><td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No se encontraron pacientes en el periodo seleccionado.</td></tr>`;
    } else if (data.tipo === "citas") {
        resumenReporte.innerHTML = UI.html`
            <div class="report-kpi-card">
                <div class="report-kpi-label">Total Citas</div>
                <div class="report-kpi-value" style="color: #2563eb;">${r.total_citas ?? 0}</div>
            </div>
            <div class="report-kpi-card">
                <div class="report-kpi-label">Pendientes</div>
                <div class="report-kpi-value" style="color: #f59e0b;">${r.pendientes ?? 0}</div>
            </div>
            <div class="report-kpi-card">
                <div class="report-kpi-label">Confirmadas / Atendidas</div>
                <div class="report-kpi-value" style="color: #10b981;">${(r.confirmadas ?? 0) + (r.atendidas ?? 0)}</div>
            </div>
            <div class="report-kpi-card">
                <div class="report-kpi-label">Canceladas</div>
                <div class="report-kpi-value" style="color: #ef4444;">${r.canceladas ?? 0}</div>
            </div>
        `;

        theadReporte.innerHTML = UI.html`
            <tr>
                <th>ID Cita</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Paciente</th>
                <th>Odontólogo</th>
                <th>Motivo</th>
                <th>Estado</th>
            </tr>
        `;

        tbodyReporte.innerHTML = filas.length ? filas.map(c => {
            const est = (c.estado || "pendiente").toLowerCase();
            return UI.html`
                <tr>
                    <td><strong>${c.idcita}</strong></td>
                    <td>${c.fecha}</td>
                    <td>${(c.hora || "").slice(0, 5)}</td>
                    <td>${c.paciente ? c.paciente.nompaciente : c.idpaciente}</td>
                    <td>${c.odontologo ? c.odontologo.nomodontologo : c.idodontologo}</td>
                    <td>${c.motivo ?? "-"}</td>
                    <td><span class="status-pill ${est}">${est}</span></td>
                </tr>
            `;
        }).join("") : `<tr><td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No hay citas registradas en el periodo seleccionado.</td></tr>`;
    } else {
        // ingresos
        resumenReporte.innerHTML = UI.html`
            <div class="report-kpi-card">
                <div class="report-kpi-label">Ingresos Totales</div>
                <div class="report-kpi-value" style="color: #10b981;">S/. ${parseFloat(r.total_ingresos || 0).toFixed(2)}</div>
            </div>
            <div class="report-kpi-card">
                <div class="report-kpi-label">Pagos Registrados</div>
                <div class="report-kpi-value" style="color: #2563eb;">${r.total_pagos ?? 0}</div>
            </div>
            <div class="report-kpi-card">
                <div class="report-kpi-label">Promedio por Pago</div>
                <div class="report-kpi-value" style="color: #8b5cf6;">S/. ${parseFloat(r.promedio_pago || 0).toFixed(2)}</div>
            </div>
        `;

        const metodos = r.por_metodo || [];
        if (metodos.length) {
            panelDesgloseMetodos.style.display = "block";
            contenidoDesgloseMetodos.innerHTML = metodos.map(m => UI.html`
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 16px;">
                    <div style="font-size: 12px; font-weight: 700; color: #64748b;">${m.metodo} (${m.cantidad})</div>
                    <div style="font-size: 16px; font-weight: 800; color: #0f172a;">S/. ${parseFloat(m.total || 0).toFixed(2)}</div>
                </div>
            `).join("");
        }

        theadReporte.innerHTML = UI.html`
            <tr>
                <th>ID Pago</th>
                <th>Fecha</th>
                <th>Paciente</th>
                <th>Tratamiento</th>
                <th>Cuota</th>
                <th>Método</th>
                <th>Importe</th>
            </tr>
        `;

        tbodyReporte.innerHTML = filas.length ? filas.map(p => {
            const pac = (p.tratamiento && p.tratamiento.cita && p.tratamiento.cita.paciente)
                ? p.tratamiento.cita.paciente.nompaciente
                : "-";
            const trat = p.tratamiento ? p.tratamiento.descripcion : p.idtratamiento;
            return UI.html`
                <tr>
                    <td><strong>#${p.idpago}</strong></td>
                    <td>${p.fecha}</td>
                    <td>${pac}</td>
                    <td>${trat}</td>
                    <td>Cuota ${p.cuota}</td>
                    <td><span class="status-pill confirmada">${p.metodo_pago || "Efectivo"}</span></td>
                    <td><strong style="color: #10b981;">S/. ${parseFloat(p.importe || 0).toFixed(2)}</strong></td>
                </tr>
            `;
        }).join("") : `<tr><td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No hay ingresos registrados en el periodo seleccionado.</td></tr>`;
    }
}

function descargarPdf() {
    if (!validarRangoFechas()) return;
    const params = construirQueryParams();
    params.append("tipo", tipoActual);
    window.location.href = `/reportes/exportar-pdf?${params.toString()}`;
}

btnGenerarReporte.addEventListener("click", async () => {
    await cargarReporte();
    if (formatoReporte.value === "pdf") {
        descargarPdf();
    }
});

btnExportarPdf.addEventListener("click", descargarPdf);

document.addEventListener("DOMContentLoaded", () => {
    aplicarPeriodoRapido("todo");
    cargarReporte();
});
