const API = "/api/pacientes";

const modal = document.getElementById("modalPaciente");
const btnNuevo = document.getElementById("btnNuevo");
const cerrarModal = document.getElementById("cerrarModal");
const guardarPaciente = document.getElementById("guardarPaciente");
const tablaPacientes = document.getElementById("tablaPacientes");
const buscarPaciente = document.getElementById("buscarPaciente");
const alertaPaciente = document.getElementById("alertaPaciente");

let editando = false;
let pacientesCache = [];

function mostrarAlerta(msg, tipo = "error") {
    if (!alertaPaciente) {
        UI.notify(msg);
        return;
    }
    alertaPaciente.textContent = msg;
    alertaPaciente.className = `inline-alert ${tipo}`;
}

function ocultarAlerta() {
    if (!alertaPaciente) return;
    alertaPaciente.className = "inline-alert";
    alertaPaciente.textContent = "";
    ["idPaciente", "dni", "telefono", "correo"].forEach(id => {
        document.getElementById(id)?.classList.remove("input-error");
    });
}

function sugerirSiguienteIdPaciente() {
    let maxId = 2000;
    pacientesCache.forEach(p => {
        const n = parseInt(p.idpaciente, 10);
        if (!isNaN(n) && n > maxId) maxId = n;
    });
    return String(maxId + 1);
}

// Abrir modal para nuevo paciente
btnNuevo.addEventListener("click", () => {
    limpiarFormulario();
    editando = false;
    document.getElementById("tituloModal").textContent = "Nuevo Paciente";
    document.getElementById("idPaciente").disabled = false;
    document.getElementById("idPaciente").value = sugerirSiguienteIdPaciente();
    modal.style.display = "flex";
});

// Cerrar modal
cerrarModal.addEventListener("click", () => {
    modal.style.display = "none";
    limpiarFormulario();
    editando = false;
    document.getElementById("idPaciente").disabled = false;
});

// Cerrar al hacer clic fuera
window.addEventListener("click", (e) => {
    if (e.target === modal) {
        modal.style.display = "none";
    }
});

// Cerrar con ESC
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        modal.style.display = "none";
        limpiarFormulario();
        editando = false;
    }
});

// Limpiar formulario
function limpiarFormulario() {
    document.getElementById("idPaciente").value = "";
    document.getElementById("nompaciente").value = "";
    document.getElementById("direccion").value = "";
    document.getElementById("telefono").value = "";
    document.getElementById("dni").value = "";
    document.getElementById("correo").value = "";
    ocultarAlerta();
}

// Mostrar todos los pacientes
async function listarPacientes() {
    return UI.paged(tablaPacientes, API, buscarPaciente, UI.renderers.paciente, result => { pacientesCache = result.data; });
}

// Guardar (Registrar o Actualizar)
guardarPaciente.addEventListener("click", async () => {
    ocultarAlerta();

    const idEl = document.getElementById("idPaciente");
    const dniEl = document.getElementById("dni");
    const telEl = document.getElementById("telefono");
    const correoEl = document.getElementById("correo");

    const paciente = {
        idpaciente: idEl.value.trim(),
        nompaciente: document.getElementById("nompaciente").value.trim(),
        direccion: document.getElementById("direccion").value.trim(),
        telefono: telEl.value.trim(),
        dni: dniEl.value.trim(),
        correo: correoEl.value.trim()
    };

    if (
        !paciente.idpaciente ||
        !paciente.nompaciente ||
        !paciente.direccion ||
        !paciente.telefono ||
        !paciente.dni
    ) {
        mostrarAlerta("Complete todos los campos obligatorios.");
        return;
    }

    // CP-041: Validación estricta de campos numéricos
    if (!/^[0-9]{1,5}$/.test(paciente.idpaciente)) {
        idEl.classList.add("input-error");
        mostrarAlerta("El ID Paciente solo permite valores numéricos (máx. 5 dígitos).");
        idEl.focus();
        return;
    }

    if (!/^[0-9]{8}$/.test(paciente.dni)) {
        dniEl.classList.add("input-error");
        mostrarAlerta("El DNI solo permite exactamente 8 dígitos numéricos.");
        dniEl.focus();
        return;
    }

    if (!/^[0-9]{9}$/.test(paciente.telefono)) {
        telEl.classList.add("input-error");
        mostrarAlerta("El teléfono solo permite exactamente 9 dígitos numéricos.");
        telEl.focus();
        return;
    }

    if (paciente.correo && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(paciente.correo)) {
        correoEl.classList.add("input-error");
        mostrarAlerta("Ingrese un formato de correo electrónico válido (ejemplo@dominio.com).");
        correoEl.focus();
        return;
    }

    guardarPaciente.disabled = true;
    guardarPaciente.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

    try {
        const respuesta = await fetch(editando ? `${API}/${paciente.idpaciente}` : API, {
            method: editando ? "PUT" : "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify(paciente)
        });

        const data = await respuesta.json();

        if (!respuesta.ok) {
            const errorMsg = data.errors
                ? Object.values(data.errors).flat().join(" ")
                : (data.message || data.error || "Ocurrió un error al guardar el paciente.");
            mostrarAlerta(errorMsg);
            return;
        }

        modal.style.display = "none";
        limpiarFormulario();
        await listarPacientes();
        UI.notify(editando ? "Paciente actualizado correctamente." : "Paciente registrado correctamente.");
    } catch (error) {
        console.error(error);
        mostrarAlerta("Error de conexión con la API.");
    } finally {
        guardarPaciente.disabled = false;
        guardarPaciente.innerHTML = '<i class="fa-solid fa-check"></i> Guardar';
    }
});

// Editar paciente
async function editarPaciente(id) {
    try {
        const respuesta = await fetch(`${API}/${id}`);
        const paciente = await respuesta.json();

        limpiarFormulario();
        document.getElementById("tituloModal").textContent = "Editar Paciente";

        document.getElementById("idPaciente").value = paciente.idpaciente;
        document.getElementById("nompaciente").value = paciente.nompaciente;
        document.getElementById("direccion").value = paciente.direccion;
        document.getElementById("telefono").value = paciente.telefono;
        document.getElementById("dni").value = paciente.dni ?? paciente.Dni ?? "";
        document.getElementById("correo").value = paciente.correo ?? "";

        document.getElementById("idPaciente").disabled = true;
        editando = true;
        modal.style.display = "flex";
    } catch (error) {
        console.error(error);
        UI.notify("No se pudo cargar el paciente.");
    }
}

// Eliminar paciente
async function eliminarPaciente(id) {
    if (!await UI.confirm("¿Desea eliminar este paciente?")) return;

    try {
        const respuesta = await fetch(`${API}/${id}`, { method: "DELETE" });
        if (!respuesta.ok) {
            UI.notify("No se pudo eliminar el paciente.");
            return;
        }
        await listarPacientes();
        UI.notify("Paciente eliminado correctamente.");
    } catch (error) {
        console.error(error);
        UI.notify("Error al eliminar el paciente.");
    }
}

// Buscar paciente (filtro en vivo)


// Inicializar
document.addEventListener("DOMContentLoaded", () => {
    listarPacientes();
});
