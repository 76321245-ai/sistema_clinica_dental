let odontologosData = [];
const API = "/api/odontologos";

const modal = document.getElementById("modalOdontologo");
const btnNuevo = document.getElementById("btnNuevo");
const cerrarModal = document.getElementById("cerrarModal");
const guardarOdontologo = document.getElementById("guardarOdontologo");
const tablaOdontologos = document.getElementById("tablaOdontologos");
const buscarOdontologo = document.getElementById("buscarOdontologo");
const alertaOdontologo = document.getElementById("alertaOdontologo");

const inputIdOdontologo = document.getElementById("idOdontologo");
const inputNomOdontologo = document.getElementById("nomodontologo");
const inputEspecialidad = document.getElementById("especialidad");
const inputTelefono = document.getElementById("telefono");
const inputTarifa = document.getElementById("tarifa");

let editando = false;

// CP-041: Marcar error si ingresan caracteres no numéricos en el teléfono
if (inputTelefono) {
    inputTelefono.addEventListener("input", function () {
        const val = this.value.trim();
        this.classList.toggle("input-error", val !== "" && !/^[0-9]+$/.test(val));
    });
}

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

if (inputTarifa) {
    inputTarifa.addEventListener("input", function () {
        const normalizado = normalizarEntradaDecimal(this.value);
        if (this.value !== normalizado) {
            this.value = normalizado;
        }
        const val = this.value.trim();
        this.classList.toggle("input-error", val !== "" && !/^\d+(\.\d{0,2})?$/.test(val));
    });
}

btnNuevo.addEventListener("click", () => {
    limpiarFormulario();
    editando = false;
    document.getElementById("tituloModal").innerHTML = '<i class="fa-solid fa-user-plus" style="color: var(--primary); margin-right: 8px;"></i>Nuevo Odontólogo';
    inputIdOdontologo.disabled = false;
    if (alertaOdontologo) alertaOdontologo.style.display = "none";
    modal.style.display = "flex";
});

cerrarModal.addEventListener("click", () => {
    modal.style.display = "none";
    limpiarFormulario();
    editando = false;
    inputIdOdontologo.disabled = false;
});

window.addEventListener("click", (e) => {
    if (e.target == modal) {
        modal.style.display = "none";
        limpiarFormulario();
        editando = false;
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
    inputIdOdontologo.value = "";
    inputNomOdontologo.value = "";
    inputEspecialidad.value = "";
    inputTelefono.value = "";
    inputTarifa.value = "";
    inputTelefono.classList.remove("input-error");
    inputTarifa.classList.remove("input-error");
    if (alertaOdontologo) alertaOdontologo.style.display = "none";
}

function mostrarAlerta(msg, tipo = "error") {
    if (!alertaOdontologo) {
        UI.notify(msg);
        return;
    }
    alertaOdontologo.style.display = "block";
    if (tipo === "error") {
        alertaOdontologo.style.background = "#fee2e2";
        alertaOdontologo.style.color = "#991b1b";
    } else {
        alertaOdontologo.style.background = "#d1fae5";
        alertaOdontologo.style.color = "#065f46";
    }
    alertaOdontologo.textContent = msg;
}

// Mostrar todos los odontólogos
async function listarOdontologos() {
    return UI.loadTable(tablaOdontologos, async () => {
        odontologosData = await UI.json(API);
        UI.localTable(tablaOdontologos, odontologosData, UI.renderers.odontologo, buscarOdontologo.value);
    });
}

// Guardar (Registrar o Actualizar)
guardarOdontologo.addEventListener("click", async () => {
    const odontologo = {
        idodontologo: inputIdOdontologo.value.trim(),
        nomodontologo: inputNomOdontologo.value.trim(),
        especialidad: inputEspecialidad.value.trim(),
        telefono: inputTelefono.value.trim(),
        tarifa: inputTarifa.value.trim()
    };

    // 1. VALIDACIÓN: NO PERMITIR CAMPOS VACÍOS
    if (
        !odontologo.idodontologo ||
        !odontologo.nomodontologo ||
        !odontologo.especialidad ||
        !odontologo.telefono ||
        !odontologo.tarifa
    ) {
        mostrarAlerta("Todos los campos son obligatorios. No se permite registrar con campos vacíos.");
        return;
    }

    // 2. VALIDACIÓN: NOMBRE MÍNIMO 3 CARACTERES
    if (odontologo.nomodontologo.length < 3) {
        mostrarAlerta("El nombre debe tener al menos 3 caracteres.");
        return;
    }

    // 3. VALIDACIÓN: CELULAR EXACTAMENTE 9 DÍGITOS
    if (!/^[0-9]{9}$/.test(odontologo.telefono)) {
        inputTelefono.classList.add("input-error");
        mostrarAlerta("El número de celular solo permite exactamente 9 dígitos numéricos.");
        inputTelefono.focus();
        return;
    }

    // 4. VALIDACIÓN: TARIFA NUMÉRICA VÁLIDA (CP-041)
    if (!/^\d+(\.\d{1,2})?$/.test(odontologo.tarifa) || Number(odontologo.tarifa) > 99999999.99) {
        inputTarifa.classList.add("input-error");
        mostrarAlerta("La tarifa debe estar entre 0 y 99999999.99, con hasta dos decimales.");
        inputTarifa.focus();
        return;
    }

    guardarOdontologo.disabled = true;
    guardarOdontologo.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

    try {
        let respuesta;
        if (editando) {
            respuesta = await fetch(API + "/" + odontologo.idodontologo, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify(odontologo)
            });
        } else {
            respuesta = await fetch(API, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify(odontologo)
            });
        }

        const data = await respuesta.json();

        if (!respuesta.ok) {
            const errorMsg = data.message || data.error || (data.errors ? Object.values(data.errors).flat().join(" ") : "Ocurrió un error al guardar el odontólogo.");
            mostrarAlerta(errorMsg);
            guardarOdontologo.disabled = false;
            guardarOdontologo.innerHTML = '<i class="fa-solid fa-check"></i> Guardar Odontólogo';
            return;
        }

        modal.style.display = "none";
        limpiarFormulario();
        await listarOdontologos();
        UI.notify(editando ? "Odontólogo actualizado correctamente." : "Odontólogo registrado correctamente.");
    } catch (error) {
        console.error(error);
        mostrarAlerta("Error de conexión con el servidor.");
    } finally {
        guardarOdontologo.disabled = false;
        guardarOdontologo.innerHTML = '<i class="fa-solid fa-check"></i> Guardar Odontólogo';
    }
});

// Editar odontólogo
async function editarOdontologo(id) {
    try {
        const respuesta = await fetch(API + "/" + id);
        const odontologo = await respuesta.json();

        limpiarFormulario();
        document.getElementById("tituloModal").innerHTML = '<i class="fa-solid fa-user-pen" style="color: var(--primary); margin-right: 8px;"></i>Editar Odontólogo';

        inputIdOdontologo.value = odontologo.idodontologo;
        inputNomOdontologo.value = odontologo.nomodontologo;
        inputEspecialidad.value = odontologo.especialidad;
        inputTelefono.value = odontologo.telefono ?? "";
        inputTarifa.value = odontologo.tarifa;

        inputIdOdontologo.disabled = true;
        editando = true;

        modal.style.display = "flex";
    } catch (error) {
        console.error(error);
        UI.notify("No se pudo cargar la información del odontólogo.");
    }
}

// Eliminar odontólogo
async function eliminarOdontologo(id) {
    const confirmar = await UI.confirm("¿Desea eliminar este odontólogo?");
    if (!confirmar) return;

    try {
        const respuesta = await fetch(API + "/" + id, {
            method: "DELETE",
            headers: {
                "Accept": "application/json"
            }
        });

        if (!respuesta.ok) {
            const data = await respuesta.json();
            UI.notify(data.message || data.error || "No se pudo eliminar el odontólogo.");
            return;
        }

        await listarOdontologos();
        UI.notify("Odontólogo eliminado correctamente.");
    } catch (error) {
        console.error(error);
        UI.notify("Error al eliminar el odontólogo.");
    }
}

// Buscar odontólogo
buscarOdontologo.addEventListener("input", function () { UI.localTable(tablaOdontologos, odontologosData, UI.renderers.odontologo, this.value); });

// Inicializar
document.addEventListener("DOMContentLoaded", () => {
    listarOdontologos();
});
