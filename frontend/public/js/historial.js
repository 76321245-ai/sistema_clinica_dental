const API_HISTORIALES = "/api/historiales";
const API_DIAGNOSTICOS = "/api/diagnosticos";
const API_TRATAMIENTOS = "/api/tratamientos";

const selectPacienteHistorial = document.getElementById("selectPacienteHistorial");
const panelResumen = document.getElementById("panelResumenPaciente");
const placeholderSinPaciente = document.getElementById("placeholderSinPaciente");
const contenidoClinico = document.getElementById("contenidoClinico");

const listaHistoriales = document.getElementById("listaHistoriales");
const listaDiagnosticos = document.getElementById("listaDiagnosticos");
const tablaHistorialTratamientos = document.getElementById("tablaHistorialTratamientos");

const btnNuevoHistorial = document.getElementById("btnNuevoHistorial");
const btnNuevoDiagnostico = document.getElementById("btnNuevoDiagnostico");
const btnNuevoTratamientoHist = document.getElementById("btnNuevoTratamientoHist");

let pacienteActualId = window.HISTORIAL_PACIENTE_INICIAL || window.USER_PACIENTE_ID || "";
let citasPacienteActual = [];

function escaparHtml(str) {
    if (str === null || str === undefined) return "";
    return String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
}

function mostrarAlertaHist(idEl, msg, tipo = "error") {
    const el = document.getElementById(idEl);
    if (!el) return;
    el.textContent = msg;
    el.className = `inline-alert ${tipo}`;
}

function ocultarAlertaHist(idEl) {
    const el = document.getElementById(idEl);
    if (!el) return;
    el.className = "inline-alert";
    el.textContent = "";
}

// Tabs clínicas
document.querySelectorAll("#tabsClinicas .pill-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        document.querySelectorAll("#tabsClinicas .pill-btn").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        const target = btn.getAttribute("data-tab");
        document.querySelectorAll(".tab-pane-clinica").forEach(p => {
            p.style.display = p.id === target ? "block" : "none";
        });
    });
});

// Cerrar modales
document.querySelectorAll(".cerrar-modal-hist").forEach(btn => {
    btn.addEventListener("click", () => {
        const modalId = btn.getAttribute("data-modal");
        const m = document.getElementById(modalId);
        if (m) m.style.display = "none";
    });
});

window.addEventListener("click", (e) => {
    ["modalHistorial", "modalDiagnostico", "modalTratamientoHist"].forEach(id => {
        const m = document.getElementById(id);
        if (m && e.target === m) m.style.display = "none";
    });
});

async function cargarHistorialPaciente(idpaciente) {
    if (!idpaciente) {
        panelResumen.style.display = "none";
        contenidoClinico.style.display = "none";
        placeholderSinPaciente.style.display = "block";
        if (btnNuevoHistorial) btnNuevoHistorial.disabled = true;
        if (btnNuevoDiagnostico) btnNuevoDiagnostico.disabled = true;
        if (btnNuevoTratamientoHist) btnNuevoTratamientoHist.disabled = true;
        return;
    }

    pacienteActualId = idpaciente;

    try {
        const res = await fetch(`${API_HISTORIALES}/paciente/${idpaciente}`);
        if (res.status === 403) {
            UI.notify("Acceso denegado. No tiene autorización para consultar este historial.");
            return;
        }
        if (!res.ok) throw new Error("No se pudo cargar el historial clínico.");

        const data = await res.json();
        const p = data.paciente || {};
        const historiales = data.historiales || [];
        const diagnosticos = data.diagnosticos || [];
        const tratamientos = data.tratamientos || [];
        citasPacienteActual = data.citas || [];

        document.getElementById("histNombrePaciente").textContent = p.nompaciente || "-";
        document.getElementById("histIdPaciente").textContent = p.idpaciente || "-";
        document.getElementById("histDniPaciente").textContent = p.dni ?? p.Dni ?? "-";
        document.getElementById("histTelefonoPaciente").textContent = p.telefono || "-";
        document.getElementById("histDireccionPaciente").textContent = p.direccion || "-";
        document.getElementById("histCorreoPaciente").textContent = p.correo || "Sin correo";

        document.getElementById("badgeTotalHistoriales").textContent = `${historiales.length} Historial(es)`;
        document.getElementById("badgeTotalDiagnosticos").textContent = `${diagnosticos.length} Diagnóstico(s)`;
        document.getElementById("badgeTotalTratamientos").textContent = `${tratamientos.length} Tratamiento(s)`;

        renderizarHistoriales(historiales);
        renderizarDiagnosticos(diagnosticos);
        renderizarTratamientosPaciente(tratamientos);
        poblarSelectCitasPaciente(citasPacienteActual);

        placeholderSinPaciente.style.display = "none";
        panelResumen.style.display = "flex";
        contenidoClinico.style.display = "block";

        if (btnNuevoHistorial) btnNuevoHistorial.disabled = false;
        if (btnNuevoDiagnostico) btnNuevoDiagnostico.disabled = false;
        if (btnNuevoTratamientoHist) btnNuevoTratamientoHist.disabled = false;
    } catch (err) {
        console.error(err);
        UI.notify("Error al cargar el historial clínico del paciente.");
    }
}

function renderizarHistoriales(historiales) {
    if (!historiales.length) {
        listaHistoriales.innerHTML = `
            <div class="clinical-card" style="text-align: center; color: #64748b;">
                No hay antecedentes u observaciones registradas aún para este paciente.
            </div>`;
        return;
    }

    listaHistoriales.innerHTML = historiales.map(h => {
        const doctor = h.odontologo ? h.odontologo.nomodontologo : "Personal de clínica";
        const btnDel = window.USER_ROLE !== "paciente"
            ? `<button class="btn delete sm" onclick="eliminarHistorial(${h.id})"><i class="fa-solid fa-trash-can"></i></button>`
            : "";

        return `
            <div class="clinical-card">
                <div class="clinical-card-header">
                    <div>
                        <strong style="color: #0f172a; font-size: 14px;">Registro Clínico #${h.id}</strong>
                        <span style="margin-left: 10px; font-size: 12px; color: #64748b;">
                            <i class="fa-regular fa-calendar"></i> ${escaparHtml(h.fecha_registro)} &bull;
                            <i class="fa-solid fa-user-doctor"></i> ${escaparHtml(doctor)}
                        </span>
                    </div>
                    ${btnDel}
                </div>
                <div class="clinical-card-body">
                    <p><strong>Antecedentes:</strong> ${escaparHtml(h.antecedentes)}</p>
                    <p><strong>Alergias:</strong> ${escaparHtml(h.alergias || "Ninguna declarada")}</p>
                    <p><strong>Observaciones:</strong> ${escaparHtml(h.observaciones)}</p>
                </div>
            </div>
        `;
    }).join("");
}

function renderizarDiagnosticos(diagnosticos) {
    if (!diagnosticos.length) {
        listaDiagnosticos.innerHTML = `
            <div class="clinical-card" style="text-align: center; color: #64748b;">
                No hay diagnósticos registrados para este paciente.
            </div>`;
        return;
    }

    listaDiagnosticos.innerHTML = diagnosticos.map(d => {
        const doctor = d.odontologo ? d.odontologo.nomodontologo : "Odontólogo";
        const citaTxt = d.idcita ? ` | Cita: ${escaparHtml(d.idcita)}` : "";
        const piezaTxt = d.pieza_dental ? `<span class="status-pill confirmada" style="margin-left: 8px;">${escaparHtml(d.pieza_dental)}</span>` : "";
        const btnDel = window.USER_ROLE !== "paciente"
            ? `<button class="btn delete sm" onclick="eliminarDiagnostico(${d.id})"><i class="fa-solid fa-trash-can"></i></button>`
            : "";

        return `
            <div class="clinical-card">
                <div class="clinical-card-header">
                    <div>
                        <strong style="color: #4338ca; font-size: 14px;">Diagnóstico #${d.id}</strong>
                        ${piezaTxt}
                        <div style="font-size: 12px; color: #64748b; margin-top: 4px;">
                            <i class="fa-regular fa-calendar"></i> ${escaparHtml(d.fecha)} &bull;
                            <i class="fa-solid fa-user-doctor"></i> ${escaparHtml(doctor)}${citaTxt}
                        </div>
                    </div>
                    ${btnDel}
                </div>
                <div class="clinical-card-body">
                    <p><strong>Descripción:</strong> ${escaparHtml(d.descripcion)}</p>
                    ${d.observaciones ? `<p><strong>Observaciones:</strong> ${escaparHtml(d.observaciones)}</p>` : ""}
                </div>
            </div>
        `;
    }).join("");
}

function renderizarTratamientosPaciente(tratamientos) {
    if (!tratamientos.length) {
        tablaHistorialTratamientos.innerHTML = `
            <tr>
                <td colspan="7" style="text-align: center; color: #64748b; padding: 20px;">
                    Este paciente no registra tratamientos anteriores.
                </td>
            </tr>`;
        return;
    }

    tablaHistorialTratamientos.innerHTML = tratamientos.map(t => {
        const fechaCita = t.cita ? t.cita.fecha : "-";
        const doctor = (t.cita && t.cita.odontologo) ? t.cita.odontologo.nomodontologo : "-";
        const tipo = t.tipo_tratamiento ? `<span class="status-pill confirmada">${escaparHtml(t.tipo_tratamiento)}</span>` : "-";

        return `
            <tr>
                <td><strong>#${escaparHtml(t.idtratamiento)}</strong></td>
                <td>${escaparHtml(t.idcita)} (${escaparHtml(fechaCita)})</td>
                <td>${tipo}</td>
                <td><strong>${escaparHtml(t.descripcion)}</strong></td>
                <td>${escaparHtml(doctor)}</td>
                <td><strong style="color: #0284c7;">S/. ${parseFloat(t.costo || 0).toFixed(2)}</strong></td>
                <td><small style="color: #64748b;">${escaparHtml(t.observaciones || "-")}</small></td>
            </tr>
        `;
    }).join("");
}

function poblarSelectCitasPaciente(citas) {
    const diagCita = document.getElementById("diagCita");
    const histCitaTrat = document.getElementById("histCitaTrat");

    if (diagCita) {
        diagCita.innerHTML = '<option value="">-- Sin cita asociada --</option>';
        citas.forEach(c => {
            const opt = document.createElement("option");
            opt.value = c.idcita;
            opt.textContent = `${c.idcita} - ${c.fecha} (${c.motivo || "Cita"})`;
            diagCita.appendChild(opt);
        });
    }

    if (histCitaTrat) {
        histCitaTrat.innerHTML = '<option value="">Seleccione una cita</option>';
        citas.forEach(c => {
            const opt = document.createElement("option");
            opt.value = c.idcita;
            opt.textContent = `${c.idcita} - ${c.fecha} (${c.motivo || "Cita"})`;
            histCitaTrat.appendChild(opt);
        });
    }
}

if (selectPacienteHistorial) {
    selectPacienteHistorial.addEventListener("change", function () {
        cargarHistorialPaciente(this.value);
    });
}

// Botones de apertura de modales (solo staff)
if (btnNuevoHistorial) {
    btnNuevoHistorial.addEventListener("click", () => {
        ocultarAlertaHist("alertaHistorial");
        document.getElementById("histAntecedentes").value = "";
        document.getElementById("histAlergias").value = "";
        document.getElementById("histObservaciones").value = "";
        if (window.USER_ODONTOLOGO_ID) {
            document.getElementById("histOdontologo").value = window.USER_ODONTOLOGO_ID;
        }
        document.getElementById("modalHistorial").style.display = "flex";
    });
}

if (btnNuevoDiagnostico) {
    btnNuevoDiagnostico.addEventListener("click", () => {
        ocultarAlertaHist("alertaDiagnostico");
        document.getElementById("diagPieza").value = "";
        document.getElementById("diagDescripcion").value = "";
        document.getElementById("diagObservaciones").value = "";
        if (window.USER_ODONTOLOGO_ID) {
            document.getElementById("diagOdontologo").value = window.USER_ODONTOLOGO_ID;
        }
        document.getElementById("modalDiagnostico").style.display = "flex";
    });
}

if (btnNuevoTratamientoHist) {
    btnNuevoTratamientoHist.addEventListener("click", async () => {
        ocultarAlertaHist("alertaTratamientoHist");
        document.getElementById("histTipoTratamiento").value = "";
        document.getElementById("histDescTrat").value = "";
        document.getElementById("histCostoTrat").value = "";
        document.getElementById("histObsTrat").value = "";

        // Sugerir siguiente ID de tratamiento
        try {
            const res = await fetch(API_TRATAMIENTOS);
            const todos = await res.json();
            let maxN = 0;
            (todos || []).forEach(t => {
                const n = parseInt(String(t.idtratamiento || "").replace(/\D/g, ""), 10);
                if (!isNaN(n) && n > maxN) maxN = n;
            });
            document.getElementById("histIdTratamiento").value = "T" + String(maxN + 1).padStart(3, "0");
        } catch (e) {
            document.getElementById("histIdTratamiento").value = "";
        }

        document.getElementById("modalTratamientoHist").style.display = "flex";
    });
}

// Guardar Historial Clínico (CP-022)
const btnGuardarHistorial = document.getElementById("btnGuardarHistorial");
if (btnGuardarHistorial) {
    btnGuardarHistorial.addEventListener("click", async () => {
        ocultarAlertaHist("alertaHistorial");

        const payload = {
            idpaciente: pacienteActualId,
            idodontologo: document.getElementById("histOdontologo").value || null,
            fecha_registro: document.getElementById("histFechaRegistro").value,
            alergias: document.getElementById("histAlergias").value.trim(),
            antecedentes: document.getElementById("histAntecedentes").value.trim(),
            observaciones: document.getElementById("histObservaciones").value.trim()
        };

        if (!payload.antecedentes || !payload.observaciones) {
            mostrarAlertaHist("alertaHistorial", "Debe ingresar los antecedentes y observaciones clínicas.");
            return;
        }

        btnGuardarHistorial.disabled = true;
        try {
            const res = await fetch(API_HISTORIALES, {
                method: "POST",
                headers: { "Content-Type": "application/json", "Accept": "application/json" },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (!res.ok) {
                const msg = data.errors ? Object.values(data.errors).flat().join(" ") : (data.message || "Error al guardar.");
                mostrarAlertaHist("alertaHistorial", msg);
                return;
            }
            document.getElementById("modalHistorial").style.display = "none";
            await cargarHistorialPaciente(pacienteActualId);
            UI.notify("Historial clínico registrado correctamente.");
        } catch (err) {
            mostrarAlertaHist("alertaHistorial", "Error de conexión con el servidor.");
        } finally {
            btnGuardarHistorial.disabled = false;
        }
    });
}

// Guardar Diagnóstico (CP-024)
const btnGuardarDiagnostico = document.getElementById("btnGuardarDiagnostico");
if (btnGuardarDiagnostico) {
    btnGuardarDiagnostico.addEventListener("click", async () => {
        ocultarAlertaHist("alertaDiagnostico");

        const payload = {
            idpaciente: pacienteActualId,
            idodontologo: document.getElementById("diagOdontologo").value || null,
            idcita: document.getElementById("diagCita").value || null,
            fecha: document.getElementById("diagFecha").value,
            pieza_dental: document.getElementById("diagPieza").value.trim(),
            descripcion: document.getElementById("diagDescripcion").value.trim(),
            observaciones: document.getElementById("diagObservaciones").value.trim()
        };

        if (!payload.descripcion) {
            mostrarAlertaHist("alertaDiagnostico", "La descripción del diagnóstico es obligatoria.");
            return;
        }

        btnGuardarDiagnostico.disabled = true;
        try {
            const res = await fetch(API_DIAGNOSTICOS, {
                method: "POST",
                headers: { "Content-Type": "application/json", "Accept": "application/json" },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (!res.ok) {
                const msg = data.errors ? Object.values(data.errors).flat().join(" ") : (data.message || "Error al guardar.");
                mostrarAlertaHist("alertaDiagnostico", msg);
                return;
            }
            document.getElementById("modalDiagnostico").style.display = "none";
            await cargarHistorialPaciente(pacienteActualId);
            // Cambiar a la pestaña diagnósticos
            document.querySelector('[data-tab="tab-diagnosticos"]')?.click();
            UI.notify("Diagnóstico registrado correctamente.");
        } catch (err) {
            mostrarAlertaHist("alertaDiagnostico", "Error de conexión con el servidor.");
        } finally {
            btnGuardarDiagnostico.disabled = false;
        }
    });
}

// Guardar Tratamiento desde Historial (CP-025)
const btnGuardarTratamientoHist = document.getElementById("btnGuardarTratamientoHist");
if (btnGuardarTratamientoHist) {
    btnGuardarTratamientoHist.addEventListener("click", async () => {
        ocultarAlertaHist("alertaTratamientoHist");

        const costoVal = document.getElementById("histCostoTrat").value.trim();
        const payload = {
            idtratamiento: document.getElementById("histIdTratamiento").value.trim(),
            idcita: document.getElementById("histCitaTrat").value,
            tipo_tratamiento: document.getElementById("histTipoTratamiento").value,
            descripcion: document.getElementById("histDescTrat").value.trim(),
            costo: costoVal,
            observaciones: document.getElementById("histObsTrat").value.trim()
        };

        if (!payload.idtratamiento || !payload.idcita || !payload.tipo_tratamiento || !payload.descripcion || !costoVal || !payload.observaciones) {
            mostrarAlertaHist("alertaTratamientoHist", "Todos los campos son obligatorios.");
            return;
        }

        if (!/^\d+(\.\d{1,2})?$/.test(costoVal) || Number(costoVal) <= 0) {
            mostrarAlertaHist("alertaTratamientoHist", "El costo debe ser un valor numérico válido mayor a 0.");
            return;
        }

        if (!/^\d{1,8}(\.\d{1,2})?$/.test(costoVal) || Number(costoVal) > 99999999.99) {
            mostrarAlertaHist("alertaTratamientoHist", "El costo admite hasta 8 dígitos enteros y 2 decimales; máximo S/ 99999999.99.");
            document.getElementById("histCostoTrat").focus();
            return;
        }

        btnGuardarTratamientoHist.disabled = true;
        try {
            const res = await fetch(API_TRATAMIENTOS, {
                method: "POST",
                headers: { "Content-Type": "application/json", "Accept": "application/json" },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (!res.ok) {
                const msg = data.errors ? Object.values(data.errors).flat().join(" ") : (data.message || "Error al guardar.");
                mostrarAlertaHist("alertaTratamientoHist", msg);
                return;
            }
            document.getElementById("modalTratamientoHist").style.display = "none";
            await cargarHistorialPaciente(pacienteActualId);
            document.querySelector('[data-tab="tab-tratamientos"]')?.click();
            UI.notify("Tratamiento registrado correctamente.");
        } catch (err) {
            mostrarAlertaHist("alertaTratamientoHist", "Error de conexión con el servidor.");
        } finally {
            btnGuardarTratamientoHist.disabled = false;
        }
    });
}

async function eliminarHistorial(id) {
    if (!await UI.confirm("¿Desea eliminar este registro del historial clínico?")) return;
    const res = await fetch(`${API_HISTORIALES}/${id}`, { method: "DELETE" });
    if (res.ok) await cargarHistorialPaciente(pacienteActualId);
}

async function eliminarDiagnostico(id) {
    if (!await UI.confirm("¿Desea eliminar este diagnóstico?")) return;
    const res = await fetch(`${API_DIAGNOSTICOS}/${id}`, { method: "DELETE" });
    if (res.ok) await cargarHistorialPaciente(pacienteActualId);
}

document.addEventListener("DOMContentLoaded", () => {
    if (pacienteActualId) {
        if (selectPacienteHistorial) selectPacienteHistorial.value = pacienteActualId;
        cargarHistorialPaciente(pacienteActualId);
    }
});
