const API = "/api/citas";
const API_PACIENTES = "/api/pacientes";
const API_ODONTOLOGOS = "/api/odontologos";

const modal = document.getElementById("modalCita");
const btnNuevo = document.getElementById("btnNuevo");
const cerrarModal = document.getElementById("cerrarModal");
const guardarCita = document.getElementById("guardarCita");
const tablaCitas = document.getElementById("tablaCitas");
const buscarCita = document.getElementById("buscarCita");
const selectPaciente = document.getElementById("selectPaciente");
const selectOdontologo = document.getElementById("selectOdontologo");
const alertaCita = document.getElementById("alertaCita");

const modalReprogramar = document.getElementById("modalReprogramarCita");
const cerrarModalReprogramar = document.getElementById("cerrarModalReprogramar");
const btnGuardarReprogramar = document.getElementById("btnGuardarReprogramar");
const alertaReprogramar = document.getElementById("alertaReprogramar");

let editando = false;
let citasCache = [];
let siguienteIdCita = "";

function hoyLocal() {
    const d = new Date();
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, "0");
    const day = String(d.getDate()).padStart(2, "0");
    return `${y}-${m}-${day}`;
}

function sugerirSiguienteIdCita() {
    if (siguienteIdCita) return siguienteIdCita;
    let maxNum = 0;
    citasCache.forEach(c => {
        const n = parseInt(String(c.idcita || "").replace(/\D/g, ""), 10);
        if (!isNaN(n) && n > maxNum) maxNum = n;
    });
    return "C" + String(maxNum + 1).padStart(3, "0");
}

function mostrarAlerta(el, msg, tipo = "error") {
    if (!el) {
        UI.notify(msg);
        return;
    }
    el.textContent = msg;
    el.className = `inline-alert ${tipo}`;
}

function ocultarAlerta(el) {
    if (!el) return;
    el.className = "inline-alert";
    el.textContent = "";
}

btnNuevo.addEventListener("click", () => {
    limpiarFormulario();
    editando = false;
    document.getElementById("tituloModal").textContent = "Nueva Cita";
    document.getElementById("idCita").disabled = false;
    document.getElementById("idCita").value = sugerirSiguienteIdCita();
    document.getElementById("fecha").min = hoyLocal();
    document.getElementById("fecha").value = hoyLocal();

    if (window.USER_ROLE === "paciente" && window.USER_PACIENTE_ID) {
        selectPaciente.value = window.USER_PACIENTE_ID;
    }

    modal.style.display = "flex";
});

cerrarModal.addEventListener("click", () => {
    modal.style.display = "none";
    limpiarFormulario();
    editando = false;
    document.getElementById("idCita").disabled = false;
});

if (cerrarModalReprogramar) {
    cerrarModalReprogramar.addEventListener("click", () => {
        modalReprogramar.style.display = "none";
        ocultarAlerta(alertaReprogramar);
    });
}

window.addEventListener("click", (e) => {
    if (e.target === modal) {
        modal.style.display = "none";
    }
    if (e.target === modalReprogramar) {
        modalReprogramar.style.display = "none";
    }
});

document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        modal.style.display = "none";
        if (modalReprogramar) modalReprogramar.style.display = "none";
        limpiarFormulario();
        editando = false;
    }
});

function limpiarFormulario() {
    document.getElementById("idCita").value = "";
    selectPaciente.value = "";
    selectOdontologo.value = "";
    document.getElementById("fecha").value = "";
    document.getElementById("hora").value = "";
    document.getElementById("motivo").value = "";
    document.getElementById("estado").value = "pendiente";
    ocultarAlerta(alertaCita);
}

// Llenar el select de pacientes
async function cargarPacientes() {
    try {
        const respuesta = await fetch(API_PACIENTES);
        const pacientes = await respuesta.json();

        selectPaciente.innerHTML = '<option value="">Seleccione un paciente</option>';
        pacientes.forEach(p => {
            const opcion = document.createElement("option");
            opcion.value = p.idpaciente;
            opcion.textContent = `${p.idpaciente} - ${p.nompaciente}`;
            selectPaciente.appendChild(opcion);
        });

        if (window.USER_ROLE === "paciente" && window.USER_PACIENTE_ID) {
            selectPaciente.value = window.USER_PACIENTE_ID;
        }
    } catch (error) {
        console.error(error);
    }
}

// Llenar el select de odontólogos
async function cargarOdontologos() {
    try {
        const respuesta = await fetch(API_ODONTOLOGOS);
        const odontologos = await respuesta.json();

        selectOdontologo.innerHTML = '<option value="">Seleccione un odontólogo</option>';
        odontologos.forEach(o => {
            const opcion = document.createElement("option");
            opcion.value = o.idodontologo;
            opcion.textContent = `${o.idodontologo} - ${o.nomodontologo} (${o.especialidad})`;
            selectOdontologo.appendChild(opcion);
        });
    } catch (error) {
        console.error(error);
    }
}

// Mostrar todas las citas
async function listarCitas() {
    return UI.paged(tablaCitas, API, buscarCita, UI.renderers.cita, result => { citasCache = result.data; siguienteIdCita = result.next_id; });
}

// Guardar (Registrar o Actualizar)
guardarCita.addEventListener("click", async () => {
    ocultarAlerta(alertaCita);

    const cita = {
        idcita: document.getElementById("idCita").value.trim(),
        idpaciente: selectPaciente.value,
        idodontologo: selectOdontologo.value,
        fecha: document.getElementById("fecha").value,
        hora: document.getElementById("hora").value,
        motivo: document.getElementById("motivo").value.trim(),
        estado: document.getElementById("estado").value
    };

    // CP-017: Solicitar seleccionar un paciente explícitamente
    if (!cita.idpaciente) {
        mostrarAlerta(alertaCita, "Debe seleccionar un paciente.");
        selectPaciente.focus();
        return;
    }

    if (!cita.idcita || !cita.idodontologo || !cita.fecha || !cita.hora || !cita.motivo || !cita.estado) {
        mostrarAlerta(alertaCita, "Todos los campos son obligatorios. No se permite registrar con campos vacíos.");
        return;
    }

    // CP-019: Rechazar fechas pasadas al registrar
    if (!editando && cita.fecha < hoyLocal()) {
        mostrarAlerta(alertaCita, "No se puede registrar una cita en una fecha pasada. Seleccione hoy o una fecha futura.");
        document.getElementById("fecha").focus();
        return;
    }

    if (cita.motivo.length < 3) {
        mostrarAlerta(alertaCita, "El motivo de la consulta debe tener al menos 3 caracteres.");
        return;
    }

    guardarCita.disabled = true;
    guardarCita.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

    try {
        const respuesta = await fetch(editando ? `${API}/${cita.idcita}` : API, {
            method: editando ? "PUT" : "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify(cita)
        });

        const data = await respuesta.json();

        if (!respuesta.ok) {
            const errorMsg = data.errors
                ? Object.values(data.errors).flat().join(" ")
                : (data.message || data.error || "Ocurrió un error al guardar la cita.");
            mostrarAlerta(alertaCita, errorMsg);
            return;
        }

        modal.style.display = "none";
        limpiarFormulario();
        await listarCitas();
        UI.notify(editando ? "Cita actualizada correctamente." : "Cita registrada correctamente.");
    } catch (error) {
        console.error(error);
        mostrarAlerta(alertaCita, "Error de conexión con el servidor.");
    } finally {
        guardarCita.disabled = false;
        guardarCita.innerHTML = '<i class="fa-solid fa-check"></i> Guardar Cita';
    }
});

// Editar cita
async function editarCita(id) {
    try {
        const respuesta = await fetch(`${API}/${id}`);
        if (!respuesta.ok) throw new Error("Error al consultar cita");
        const cita = await respuesta.json();

        limpiarFormulario();
        document.getElementById("tituloModal").textContent = "Editar Cita";
        document.getElementById("idCita").value = cita.idcita;
        selectPaciente.value = cita.idpaciente;
        selectOdontologo.value = cita.idodontologo;
        document.getElementById("fecha").removeAttribute("min");
        document.getElementById("fecha").value = cita.fecha;
        document.getElementById("hora").value = (cita.hora || "").slice(0, 5);
        document.getElementById("motivo").value = cita.motivo ?? "";
        document.getElementById("estado").value = cita.estado ?? "pendiente";

        document.getElementById("idCita").disabled = true;
        editando = true;
        modal.style.display = "flex";
    } catch (error) {
        console.error(error);
        UI.notify("No se pudo cargar la cita.");
    }
}

// Reprogramar cita (CP-020)
function abrirReprogramar(id) {
    const cita = citasCache.find(c => c.idcita === id);
    if (!cita) return;

    ocultarAlerta(alertaReprogramar);
    document.getElementById("reprogramarIdCita").value = cita.idcita;

    const nombrePaciente = cita.paciente ? cita.paciente.nompaciente : cita.idpaciente;
    const nombreOdontologo = cita.odontologo ? cita.odontologo.nomodontologo : cita.idodontologo;
    document.getElementById("reprogramarInfo").textContent =
        `Cita ${cita.idcita} — Paciente: ${nombrePaciente} | Odontólogo: ${nombreOdontologo}`;

    const hoy = hoyLocal();
    const inputFecha = document.getElementById("reprogramarFecha");
    inputFecha.min = hoy;
    inputFecha.value = cita.fecha >= hoy ? cita.fecha : hoy;
    document.getElementById("reprogramarHora").value = (cita.hora || "").slice(0, 5);

    modalReprogramar.style.display = "flex";
}

if (btnGuardarReprogramar) {
    btnGuardarReprogramar.addEventListener("click", async () => {
        ocultarAlerta(alertaReprogramar);

        const id = document.getElementById("reprogramarIdCita").value;
        const fecha = document.getElementById("reprogramarFecha").value;
        const hora = document.getElementById("reprogramarHora").value;

        if (!fecha || !hora) {
            mostrarAlerta(alertaReprogramar, "Debe seleccionar la nueva fecha y hora.");
            return;
        }

        if (fecha < hoyLocal()) {
            mostrarAlerta(alertaReprogramar, "No se puede reprogramar una cita a una fecha pasada.");
            return;
        }

        btnGuardarReprogramar.disabled = true;
        btnGuardarReprogramar.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Reprogramando...';

        try {
            const respuesta = await fetch(`${API}/${id}/reprogramar`, {
                method: "PATCH",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ fecha, hora })
            });

            const data = await respuesta.json();

            if (!respuesta.ok) {
                const msg = data.errors
                    ? Object.values(data.errors).flat().join(" ")
                    : (data.message || "No se pudo reprogramar la cita.");
                mostrarAlerta(alertaReprogramar, msg);
                return;
            }

            modalReprogramar.style.display = "none";
            await listarCitas();
            UI.notify("Cita reprogramada correctamente.");
        } catch (error) {
            console.error(error);
            mostrarAlerta(alertaReprogramar, "Error de conexión con el servidor.");
        } finally {
            btnGuardarReprogramar.disabled = false;
            btnGuardarReprogramar.innerHTML = '<i class="fa-solid fa-calendar-day"></i> Confirmar Reprogramación';
        }
    });
}

// Cancelar cita (CP-021)
async function cancelarCita(id) {
    if (!await UI.confirm("¿Desea cancelar esta cita? El estado cambiará a cancelada.")) {
        return;
    }

    try {
        const respuesta = await fetch(`${API}/${id}/cancelar`, {
            method: "PATCH",
            headers: {
                "Accept": "application/json"
            }
        });

        const data = await respuesta.json();

        if (!respuesta.ok) {
            UI.notify(data.message || "No se pudo cancelar la cita.");
            return;
        }

        await listarCitas();
        UI.notify("Cita cancelada correctamente.");
    } catch (error) {
        console.error(error);
        UI.notify("Error al cancelar la cita.");
    }
}

// Eliminar cita
async function eliminarCita(id) {
    if (!await UI.confirm("¿Desea eliminar esta cita?")) return;

    try {
        const respuesta = await fetch(`${API}/${id}`, {
            method: "DELETE"
        });

        if (!respuesta.ok) {
            UI.notify("No se pudo eliminar la cita.");
            return;
        }

        await listarCitas();
        UI.notify("Cita eliminada correctamente.");
    } catch (error) {
        console.error(error);
        UI.notify("Error al eliminar la cita.");
    }
}

// Buscar cita


// Inicializar
document.addEventListener("DOMContentLoaded", async () => {
    btnNuevo.disabled = true;
    try { await Promise.all([cargarPacientes(), cargarOdontologos(), listarCitas()]); }
    finally { btnNuevo.disabled = false; }
    if (new URLSearchParams(location.search).has('nueva')) btnNuevo.click();
});
