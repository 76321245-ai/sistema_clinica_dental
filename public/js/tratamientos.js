const API = "/api/tratamientos";
const API_CITAS = "/api/citas";
const API_PACIENTES = "/api/pacientes";

const modal = document.getElementById("modalTratamiento");
const btnNuevo = document.getElementById("btnNuevo");
const cerrarModal = document.getElementById("cerrarModal");
const guardarTratamiento = document.getElementById("guardarTratamiento");
const tablaTratamientos = document.getElementById("tablaTratamientos");
const buscarTratamiento = document.getElementById("buscarTratamiento");
const filtroPacienteTratamiento = document.getElementById("filtroPacienteTratamiento");
const selectCita = document.getElementById("selectCita");
const alertaTratamiento = document.getElementById("alertaTratamiento");

let editando = false;
let tratamientosCache = [];

function mostrarAlerta(msg, tipo = "error") {
    if (!alertaTratamiento) {
        UI.notify(msg);
        return;
    }
    alertaTratamiento.textContent = msg;
    alertaTratamiento.className = `inline-alert ${tipo}`;
}

function ocultarAlerta() {
    if (!alertaTratamiento) return;
    alertaTratamiento.className = "inline-alert";
    alertaTratamiento.textContent = "";
    document.getElementById("costo")?.classList.remove("input-error");
}

function sugerirSiguienteId() {
    let maxN = 0;
    tratamientosCache.forEach(t => {
        const n = parseInt(String(t.idtratamiento || "").replace(/\D/g, ""), 10);
        if (!isNaN(n) && n > maxN) maxN = n;
    });
    return "T" + String(maxN + 1).padStart(3, "0");
}

btnNuevo.addEventListener("click", () => {
    limpiarFormulario();
    editando = false;
    document.getElementById("tituloModal").textContent = "Nuevo Tratamiento";
    document.getElementById("idTratamiento").disabled = false;
    document.getElementById("idTratamiento").value = sugerirSiguienteId();
    modal.style.display = "flex";
});

cerrarModal.addEventListener("click", () => {
    modal.style.display = "none";
    limpiarFormulario();
    editando = false;
    document.getElementById("idTratamiento").disabled = false;
});

window.addEventListener("click", (e) => {
    if (e.target === modal) {
        modal.style.display = "none";
    }
});

document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        modal.style.display = "none";
        limpiarFormulario();
        editando = false;
    }
});

function limpiarFormulario() {
    document.getElementById("idTratamiento").value = "";
    selectCita.value = "";
    document.getElementById("tipoTratamiento").value = "";
    document.getElementById("descripcion").value = "";
    document.getElementById("costo").value = "";
    document.getElementById("observaciones").value = "";
    ocultarAlerta();
}

async function cargarPacientesFiltro() {
    if (!filtroPacienteTratamiento) return;
    try {
        const res = await fetch(API_PACIENTES);
        const pacientes = await res.json();
        filtroPacienteTratamiento.innerHTML = '<option value="">Todos los pacientes (Historial completo)</option>';
        (pacientes || []).forEach(p => {
            const opt = document.createElement("option");
            opt.value = p.idpaciente;
            opt.textContent = `Paciente #${p.idpaciente} - ${p.nompaciente}`;
            filtroPacienteTratamiento.appendChild(opt);
        });
    } catch (err) {
        console.error(err);
    }
}

// Llenar el select de citas
async function cargarCitas() {
    try {
        const respuesta = await fetch(API_CITAS);
        const citas = await respuesta.json();
        selectCita.innerHTML = '<option value="">Seleccione una cita</option>';

        citas.forEach(c => {
            const nombrePaciente = c.paciente ? c.paciente.nompaciente : c.idpaciente;
            const opcion = document.createElement("option");
            opcion.value = c.idcita;
            opcion.textContent = `${c.idcita} - ${nombrePaciente} (${c.fecha})`;
            selectCita.appendChild(opcion);
        });
    } catch (error) {
        console.error(error);
    }
}

// Mostrar todos los tratamientos (o filtrados por paciente)
async function listarTratamientos(idpaciente = "") {
    return UI.loadTable(tablaTratamientos, async () => {
        const selected = idpaciente || filtroPacienteTratamiento?.value || "";
        tratamientosCache = await UI.json(selected ? API + '?idpaciente=' + encodeURIComponent(selected) : API);
        UI.localTable(tablaTratamientos, tratamientosCache, UI.renderers.tratamiento, buscarTratamiento.value);
    });
}

if (filtroPacienteTratamiento) {
    filtroPacienteTratamiento.addEventListener("change", function () {
        listarTratamientos(this.value);
    });
}

// Guardar (Registrar o Actualizar)
guardarTratamiento.addEventListener("click", async () => {
    ocultarAlerta();

    const costoInput = document.getElementById("costo");
    const tratamiento = {
        idtratamiento: document.getElementById("idTratamiento").value.trim(),
        idcita: selectCita.value,
        tipo_tratamiento: document.getElementById("tipoTratamiento").value.trim(),
        descripcion: document.getElementById("descripcion").value.trim(),
        costo: costoInput.value.trim(),
        observaciones: document.getElementById("observaciones").value.trim()
    };

    if (
        !tratamiento.idtratamiento ||
        !tratamiento.idcita ||
        !tratamiento.tipo_tratamiento ||
        !tratamiento.descripcion ||
        !tratamiento.costo ||
        !tratamiento.observaciones
    ) {
        mostrarAlerta("Todos los campos son obligatorios. No se permite registrar con campos vacíos.");
        return;
    }

    // CP-041: Validar campo numérico costo sin letras o símbolos inválidos
    if (!/^\d+(\.\d{1,2})?$/.test(tratamiento.costo) || Number(tratamiento.costo) <= 0) {
        costoInput.classList.add("input-error");
        mostrarAlerta("El costo debe ser un valor numérico válido mayor a 0 (ej: 150.00).");
        costoInput.focus();
        return;
    }

    if (!/^\d{1,8}(\.\d{1,2})?$/.test(tratamiento.costo) || Number(tratamiento.costo) > 99999999.99) {
        costoInput.classList.add("input-error");
        mostrarAlerta("El costo admite hasta 8 dígitos enteros y 2 decimales; máximo S/ 99999999.99.");
        costoInput.focus();
        return;
    }

    guardarTratamiento.disabled = true;
    guardarTratamiento.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

    try {
        const respuesta = await fetch(editando ? `${API}/${tratamiento.idtratamiento}` : API, {
            method: editando ? "PUT" : "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify(tratamiento)
        });

        const data = await respuesta.json();

        if (!respuesta.ok) {
            const errorMsg = data.errors
                ? Object.values(data.errors).flat().join(" ")
                : (data.message || data.error || "Ocurrió un error al guardar el tratamiento.");
            mostrarAlerta(errorMsg);
            return;
        }

        modal.style.display = "none";
        limpiarFormulario();
        await listarTratamientos(filtroPacienteTratamiento ? filtroPacienteTratamiento.value : "");
        UI.notify(editando ? "Tratamiento actualizado correctamente." : "Tratamiento registrado correctamente.");
    } catch (error) {
        console.error(error);
        mostrarAlerta("Error de conexión con el servidor.");
    } finally {
        guardarTratamiento.disabled = false;
        guardarTratamiento.innerHTML = '<i class="fa-solid fa-check"></i> Guardar Tratamiento';
    }
});

// Editar tratamiento
async function editarTratamiento(id) {
    try {
        const respuesta = await fetch(`${API}/${id}`);
        const tratamiento = await respuesta.json();

        limpiarFormulario();
        document.getElementById("tituloModal").textContent = "Editar Tratamiento";
        document.getElementById("idTratamiento").value = tratamiento.idtratamiento;
        selectCita.value = tratamiento.idcita;
        document.getElementById("tipoTratamiento").value = tratamiento.tipo_tratamiento ?? "Otro";
        document.getElementById("descripcion").value = tratamiento.descripcion;
        document.getElementById("costo").value = tratamiento.costo;
        document.getElementById("observaciones").value = tratamiento.observaciones ?? "";

        document.getElementById("idTratamiento").disabled = true;
        editando = true;
        modal.style.display = "flex";
    } catch (error) {
        console.error(error);
        UI.notify("No se pudo cargar el tratamiento.");
    }
}

// Eliminar tratamiento
async function eliminarTratamiento(id) {
    if (!await UI.confirm("¿Desea eliminar este tratamiento?")) return;

    try {
        const respuesta = await fetch(`${API}/${id}`, { method: "DELETE" });
        if (!respuesta.ok) {
            UI.notify("No se pudo eliminar el tratamiento.");
            return;
        }
        await listarTratamientos(filtroPacienteTratamiento ? filtroPacienteTratamiento.value : "");
        UI.notify("Tratamiento eliminado correctamente.");
    } catch (error) {
        console.error(error);
        UI.notify("Error al eliminar el tratamiento.");
    }
}

// Buscar tratamiento en tabla
buscarTratamiento.addEventListener("input", function () { UI.localTable(tablaTratamientos, tratamientosCache, UI.renderers.tratamiento, this.value); });

function normalizarEntradaDecimal(valor) {
    let resultado = String(valor);
    const primerPunto = resultado.indexOf(".");
    if (primerPunto !== -1) {
        let parteEntera = resultado.slice(0, primerPunto);
        const parteDecimal = resultado.slice(primerPunto + 1).replace(/\./g, "");
        parteEntera = parteEntera.replace(/^0+(?=\d)/, "");
        resultado = `${parteEntera}.${parteDecimal}`;
    } else {
        resultado = resultado.replace(/^0+(?=\d)/, "");
    }
    return resultado;
}

const inputCosto = document.getElementById("costo");
if (inputCosto) {
    inputCosto.addEventListener("input", function () {
        const normalizado = normalizarEntradaDecimal(this.value);
        if (this.value !== normalizado) {
            this.value = normalizado;
        }
    });
}

// Inicializar
document.addEventListener("DOMContentLoaded", () => {
    cargarPacientesFiltro();
    cargarCitas();
    listarTratamientos();
});
