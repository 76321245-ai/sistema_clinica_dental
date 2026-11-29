const API = "/api/pagos";
const API_TRATAMIENTOS = "/api/tratamientos";

const modal = document.getElementById("modalPago");
const btnNuevo = document.getElementById("btnNuevo");
const cerrarModal = document.getElementById("cerrarModal");
const guardarPago = document.getElementById("guardarPago");
const tablaPagos = document.getElementById("tablaPagos");
const buscarPago = document.getElementById("buscarPago");
const selectTratamiento = document.getElementById("selectTratamiento");
const alertaPago = document.getElementById("alertaPago");

const buscarDniPago = document.getElementById("buscarDniPago");
const btnBuscarDniPago = document.getElementById("btnBuscarDniPago");
const btnLimpiarDniPago = document.getElementById("btnLimpiarDniPago");

let editando = false;
let pagosCache = [];

function mostrarAlerta(msg, tipo = "error") {
    if (!alertaPago) {
        UI.notify(msg);
        return;
    }
    alertaPago.textContent = msg;
    alertaPago.className = `inline-alert ${tipo}`;
}

function ocultarAlerta() {
    if (!alertaPago) return;
    alertaPago.className = "inline-alert";
    alertaPago.textContent = "";
    document.getElementById("importe")?.classList.remove("input-error");
    document.getElementById("cuota")?.classList.remove("input-error");
}

function hoyLocal() {
    const d = new Date();
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
}

function sugerirSiguienteIdPago() {
    let maxN = 0;
    pagosCache.forEach(p => {
        const n = parseInt(String(p.idpago || "").replace(/\D/g, ""), 10);
        if (!isNaN(n) && n > maxN) maxN = n;
    });
    return "P" + String(maxN + 1).padStart(3, "0");
}

if (btnNuevo && modal) {
    btnNuevo.addEventListener("click", () => {
        limpiarFormulario();
        editando = false;
        document.getElementById("tituloModal").textContent = "Nuevo Pago";
        document.getElementById("idPago").disabled = false;
        document.getElementById("idPago").value = sugerirSiguienteIdPago();
        document.getElementById("fecha").value = hoyLocal();
        document.getElementById("cuota").value = "1";
        document.getElementById("metodoPago").value = "Efectivo";
        modal.style.display = "flex";
    });
}

if (cerrarModal && modal) {
    cerrarModal.addEventListener("click", () => {
        modal.style.display = "none";
        limpiarFormulario();
        editando = false;
        document.getElementById("idPago").disabled = false;
    });
}

window.addEventListener("click", (e) => {
    if (modal && e.target === modal) {
        modal.style.display = "none";
    }
});

document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && modal) {
        modal.style.display = "none";
        limpiarFormulario();
        editando = false;
    }
});

function limpiarFormulario() {
    if (!modal) return;
    document.getElementById("idPago").value = "";
    if (selectTratamiento) selectTratamiento.value = "";
    document.getElementById("cuota").value = "";
    document.getElementById("fecha").value = "";
    document.getElementById("metodoPago").value = "Efectivo";
    document.getElementById("importe").value = "";
    ocultarAlerta();
}

// Llenar el select de tratamientos
async function cargarTratamientos() {
    if (!selectTratamiento) return;
    try {
        const respuesta = await fetch(API_TRATAMIENTOS);
        const tratamientos = await respuesta.json();
        selectTratamiento.innerHTML = '<option value="">Seleccione un tratamiento</option>';

        tratamientos.forEach(t => {
            const nombrePaciente = t.cita && t.cita.paciente ? t.cita.paciente.nompaciente : "";
            const opcion = document.createElement("option");
            opcion.value = t.idtratamiento;
            opcion.textContent = `${t.idtratamiento} - ${t.descripcion}${nombrePaciente ? " (" + nombrePaciente + ")" : ""}`;
            selectTratamiento.appendChild(opcion);
        });
    } catch (error) {
        console.error(error);
    }
}

// Mostrar pagos (todos o filtrados por DNI)
async function listarPagos(dni = "") {
    return UI.loadTable(tablaPagos, async () => {
        const selected = dni || buscarDniPago?.value.trim() || "";
        pagosCache = await UI.json(selected ? API + '?dni=' + encodeURIComponent(selected) : API);
        UI.localTable(tablaPagos, pagosCache, UI.renderers.pago, buscarPago?.value || "");
    });
}

// Consultar pagos de paciente por DNI (CP-031)
if (btnBuscarDniPago && buscarDniPago) {
    const ejecutarBusquedaDni = () => {
        const dni = buscarDniPago.value.trim();
        if (dni && !/^[0-9]{1,8}$/.test(dni)) {
            UI.notify("El DNI debe contener solo dígitos numéricos.");
            buscarDniPago.focus();
            return;
        }
        if (btnLimpiarDniPago) {
            btnLimpiarDniPago.style.display = dni ? "inline-flex" : "none";
        }
        listarPagos(dni);
    };

    btnBuscarDniPago.addEventListener("click", ejecutarBusquedaDni);
    buscarDniPago.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
            e.preventDefault();
            ejecutarBusquedaDni();
        }
    });
}

if (btnLimpiarDniPago && buscarDniPago) {
    btnLimpiarDniPago.addEventListener("click", () => {
        buscarDniPago.value = "";
        btnLimpiarDniPago.style.display = "none";
        listarPagos();
    });
}

// Guardar (Registrar o Actualizar)
if (guardarPago) {
    guardarPago.addEventListener("click", async () => {
        ocultarAlerta();

        const cuotaEl = document.getElementById("cuota");
        const importeEl = document.getElementById("importe");

        const pago = {
            idpago: document.getElementById("idPago").value.trim(),
            idtratamiento: selectTratamiento.value,
            cuota: cuotaEl.value.trim(),
            fecha: document.getElementById("fecha").value,
            metodo_pago: document.getElementById("metodoPago").value,
            importe: importeEl.value.trim()
        };

        // CP-029: Solicitar ingresar el importe cuando está vacío
        if (!pago.importe) {
            importeEl.classList.add("input-error");
            mostrarAlerta("Debe ingresar el importe del pago.");
            importeEl.focus();
            return;
        }

        // CP-041: Rechazar caracteres no numéricos en importe
        if (!/^-?\d+(\.\d{1,2})?$/.test(pago.importe)) {
            importeEl.classList.add("input-error");
            mostrarAlerta("El importe solo permite valores numéricos válidos.");
            importeEl.focus();
            return;
        }

        // CP-028: Rechazar importe negativo o cero
        if (Number(pago.importe) <= 0) {
            importeEl.classList.add("input-error");
            mostrarAlerta("El importe debe ser mayor a 0. No se permiten valores negativos ni cero.");
            importeEl.focus();
            return;
        }

        if (!/^\d{1,8}(\.\d{1,2})?$/.test(pago.importe) || Number(pago.importe) > 99999999.99) {
            importeEl.classList.add("input-error");
            mostrarAlerta("El importe admite hasta 8 dígitos enteros y 2 decimales; máximo S/ 99999999.99.");
            importeEl.focus();
            return;
        }

        // CP-041: Rechazar caracteres no numéricos en cuota
        if (!pago.cuota || !/^[0-9]{1,3}$/.test(pago.cuota) || Number(pago.cuota) < 1 || Number(pago.cuota) > 127) {
            cuotaEl.classList.add("input-error");
            mostrarAlerta("La cuota debe ser un número entero entre 1 y 127.");
            cuotaEl.focus();
            return;
        }

        if (!pago.idpago || !pago.idtratamiento || !pago.fecha || !pago.metodo_pago) {
            mostrarAlerta("Todos los campos son obligatorios. No se permite registrar con campos vacíos.");
            return;
        }

        guardarPago.disabled = true;
        guardarPago.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

        try {
            const respuesta = await fetch(editando ? `${API}/${pago.idpago}` : API, {
                method: editando ? "PUT" : "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify(pago)
            });

            const data = await respuesta.json();

            if (!respuesta.ok) {
                const errorMsg = data.errors
                    ? Object.values(data.errors).flat().join(" ")
                    : (data.message || data.error || "Ocurrió un error al guardar el pago.");
                mostrarAlerta(errorMsg);
                return;
            }

            modal.style.display = "none";
            limpiarFormulario();
            await listarPagos(buscarDniPago ? buscarDniPago.value.trim() : "");
            UI.notify(editando ? "Pago actualizado correctamente." : "Pago registrado correctamente.");
        } catch (error) {
            console.error(error);
            mostrarAlerta("Error de conexión con el servidor.");
        } finally {
            guardarPago.disabled = false;
            guardarPago.innerHTML = '<i class="fa-solid fa-check"></i> Guardar Pago';
        }
    });
}

// Editar pago
async function editarPago(id) {
    try {
        const respuesta = await fetch(`${API}/${id}`);
        const pago = await respuesta.json();

        limpiarFormulario();
        document.getElementById("tituloModal").textContent = "Editar Pago";
        document.getElementById("idPago").value = pago.idpago;
        selectTratamiento.value = pago.idtratamiento;
        document.getElementById("cuota").value = pago.cuota;
        document.getElementById("fecha").value = pago.fecha;
        document.getElementById("metodoPago").value = pago.metodo_pago || "Efectivo";
        document.getElementById("importe").value = pago.importe;

        document.getElementById("idPago").disabled = true;
        editando = true;
        modal.style.display = "flex";
    } catch (error) {
        console.error(error);
        UI.notify("No se pudo cargar el pago.");
    }
}

// Eliminar pago
async function eliminarPago(id) {
    if (!await UI.confirm("¿Desea eliminar este pago?")) return;

    try {
        const respuesta = await fetch(`${API}/${id}`, { method: "DELETE" });
        if (!respuesta.ok) {
            UI.notify("No se pudo eliminar el pago.");
            return;
        }
        await listarPagos(buscarDniPago ? buscarDniPago.value.trim() : "");
        UI.notify("Pago eliminado correctamente.");
    } catch (error) {
        console.error(error);
        UI.notify("Error al eliminar el pago.");
    }
}

// Buscar pago en vivo en la tabla
if (buscarPago) {
    buscarPago.addEventListener("input", function () { UI.localTable(tablaPagos, pagosCache, UI.renderers.pago, this.value); });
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

function normalizarCerosInicialesEntero(valor) {
    return String(valor).replace(/^0+(?=\d)/, "");
}

const inputImporte = document.getElementById("importe");
const inputCuota = document.getElementById("cuota");

if (inputImporte) {
    inputImporte.addEventListener("input", function () {
        const normalizado = normalizarEntradaDecimal(this.value);
        if (this.value !== normalizado) {
            this.value = normalizado;
        }
    });
}

if (inputCuota) {
    inputCuota.addEventListener("input", function () {
        const normalizado = normalizarCerosInicialesEntero(this.value);
        if (this.value !== normalizado) {
            this.value = normalizado;
        }
    });
}

// Inicializar
document.addEventListener("DOMContentLoaded", () => {
    cargarTratamientos();
    listarPagos();
});
