const API_USUARIOS = "/api/usuarios";

const modalUsuario = document.getElementById("modalUsuario");
const btnNuevoUsuario = document.getElementById("btnNuevoUsuario");
const cerrarModalUsuario = document.getElementById("cerrarModalUsuario");
const btnCancelarUsuario = document.getElementById("btnCancelarUsuario");
const btnGuardarUsuario = document.getElementById("btnGuardarUsuario");
const tablaUsuarios = document.getElementById("tablaUsuarios");
const buscarUsuario = document.getElementById("buscarUsuario");
const alertaModalUsuario = document.getElementById("alertaModalUsuario");

const userId = document.getElementById("userId");
const userName = document.getElementById("userName");
const userEmail = document.getElementById("userEmail");
const userRol = document.getElementById("userRol");
const userPassword = document.getElementById("userPassword");
const userOdontologo = document.getElementById("userOdontologo");
const userPaciente = document.getElementById("userPaciente");

const grupoVinculoOdontologo = document.getElementById("grupoVinculoOdontologo");
const grupoVinculoPaciente = document.getElementById("grupoVinculoPaciente");
const reqPasswordStar = document.getElementById("reqPasswordStar");
const helpPassword = document.getElementById("helpPassword");
const tituloModalUsuario = document.getElementById("tituloModalUsuario");

let listaUsuariosData = [];
let filtroRolActual = "all";
let editandoUsuario = false;

// Alternar campos según el rol seleccionado
userRol.addEventListener("change", function () {
    const rol = this.value;
    if (rol === "odontologo") {
        grupoVinculoOdontologo.style.display = "block";
        grupoVinculoPaciente.style.display = "none";
        userPaciente.value = "";
    } else if (rol === "paciente") {
        grupoVinculoOdontologo.style.display = "none";
        grupoVinculoPaciente.style.display = "block";
        userOdontologo.value = "";
    } else {
        grupoVinculoOdontologo.style.display = "none";
        grupoVinculoPaciente.style.display = "none";
        userOdontologo.value = "";
        userPaciente.value = "";
    }
});

// Modal Abrir / Cerrar
if (btnNuevoUsuario) {
    btnNuevoUsuario.addEventListener("click", () => {
        limpiarFormularioUsuario();
        editandoUsuario = false;
        tituloModalUsuario.innerHTML = '<i class="fa-solid fa-user-plus" style="color: var(--primary); margin-right: 8px;"></i>Nuevo Usuario';
        reqPasswordStar.style.display = "inline";
        helpPassword.style.display = "none";
        userPassword.required = true;
        alertaModalUsuario.style.display = "none";
        modalUsuario.style.display = "flex";
    });
}

function ocultarModal() {
    modalUsuario.style.display = "none";
    limpiarFormularioUsuario();
    editandoUsuario = false;
}

if (cerrarModalUsuario) cerrarModalUsuario.addEventListener("click", ocultarModal);
if (btnCancelarUsuario) btnCancelarUsuario.addEventListener("click", ocultarModal);

window.addEventListener("click", (e) => {
    if (e.target === modalUsuario) ocultarModal();
});

document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && modalUsuario.style.display === "flex") ocultarModal();
});

function limpiarFormularioUsuario() {
    userId.value = "";
    userName.value = "";
    userEmail.value = "";
    userRol.value = "administrador";
    userPassword.value = "";
    userOdontologo.value = "";
    userPaciente.value = "";
    grupoVinculoOdontologo.style.display = "none";
    grupoVinculoPaciente.style.display = "none";
    alertaModalUsuario.style.display = "none";
}

// Cargar y Listar Usuarios
async function listarUsuarios() {
    try {
        const res = await fetch(API_USUARIOS);
        if (!res.ok) throw new Error("Error al consultar API");
        listaUsuariosData = await res.json();
        renderizarTablaUsuarios();
    } catch (err) {
        console.error(err);
        tablaUsuarios.innerHTML = `
            <tr>
                <td colspan="7" style="text-align: center; color: #ef4444; padding: 20px;">
                    <i class="fa-solid fa-triangle-exclamation"></i> Error al cargar usuarios desde el servidor.
                </td>
            </tr>
        `;
    }
}

function renderizarTablaUsuarios() {
    const filtered = listaUsuariosData.filter(u => filtroRolActual === 'all' || u.rol === filtroRolActual);
    UI.localTable(tablaUsuarios, filtered, UI.renderers.usuario, buscarUsuario.value);
}

// Filtros por Roles
const pillsRoles = document.querySelectorAll("#filtroRoles .pill-btn");
pillsRoles.forEach(pill => {
    pill.addEventListener("click", () => {
        pillsRoles.forEach(p => p.classList.remove("active"));
        pill.classList.add("active");
        filtroRolActual = pill.getAttribute("data-role");
        renderizarTablaUsuarios();
    });
});

buscarUsuario.addEventListener("keyup", renderizarTablaUsuarios);

// Guardar Usuario (Crear o Actualizar)
btnGuardarUsuario.addEventListener("click", async () => {
    const id = userId.value;
    const name = userName.value.trim();
    const email = userEmail.value.trim();
    const rol = userRol.value;
    const password = userPassword.value;
    const idodontologo = userOdontologo.value;
    const idpaciente = userPaciente.value;

    if (!name || !email || !rol) {
        mostrarAlerta("Todos los campos obligatorios deben completarse. No se permiten campos vacíos.", "error");
        return;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        mostrarAlerta("Ingrese un formato de correo electrónico válido (ejemplo@correo.com).", "error");
        return;
    }

    if (!editandoUsuario && (!password || password.length < 6)) {
        mostrarAlerta("La contraseña debe tener como mínimo 6 caracteres.", "error");
        return;
    }

    const payload = {
        name,
        email,
        rol,
        idodontologo: rol === "odontologo" ? idodontologo : null,
        idpaciente: rol === "paciente" ? idpaciente : null,
    };

    if (password) {
        payload.password = password;
    }

    btnGuardarUsuario.disabled = true;
    btnGuardarUsuario.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

    try {
        let res;
        if (editandoUsuario) {
            res = await fetch(`${API_USUARIOS}/${id}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify(payload)
            });
        } else {
            res = await fetch(API_USUARIOS, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify(payload)
            });
        }

        const data = await res.json();

        if (res.ok) {
            ocultarModal();
            await listarUsuarios();
            UI.notify(editandoUsuario ? "¡Usuario actualizado exitosamente!" : "¡Usuario creado exitosamente!");
        } else {
            const errorMsg = data.message || data.error || (data.errors ? Object.values(data.errors).flat().join(" ") : "Error al guardar el usuario.");
            mostrarAlerta(errorMsg, "error");
        }
    } catch (e) {
        console.error(e);
        mostrarAlerta("Error de conexión al guardar el usuario.", "error");
    } finally {
        btnGuardarUsuario.disabled = false;
        btnGuardarUsuario.innerHTML = '<i class="fa-solid fa-check"></i> Guardar Usuario';
    }
});

function mostrarAlerta(msg, tipo = "error") {
    alertaModalUsuario.style.display = "block";
    if (tipo === "error") {
        alertaModalUsuario.style.background = "#fee2e2";
        alertaModalUsuario.style.color = "#991b1b";
    } else {
        alertaModalUsuario.style.background = "#d1fae5";
        alertaModalUsuario.style.color = "#065f46";
    }
    alertaModalUsuario.textContent = msg;
}

// Editar Usuario
async function editarUsuario(id) {
    try {
        const res = await fetch(`${API_USUARIOS}/${id}`);
        if (!res.ok) throw new Error("No se pudo obtener el usuario");
        const u = await res.json();

        limpiarFormularioUsuario();
        editandoUsuario = true;

        tituloModalUsuario.innerHTML = '<i class="fa-solid fa-user-pen" style="color: var(--primary); margin-right: 8px;"></i>Editar Usuario';
        reqPasswordStar.style.display = "none";
        helpPassword.style.display = "block";
        userPassword.required = false;

        userId.value = u.id;
        userName.value = u.name;
        userEmail.value = u.email;
        userRol.value = u.rol || "paciente";

        // Disparar evento para ajustar campos de vinculación
        userRol.dispatchEvent(new Event("change"));

        if (u.idodontologo) userOdontologo.value = u.idodontologo;
        if (u.idpaciente) userPaciente.value = u.idpaciente;

        modalUsuario.style.display = "flex";
    } catch (e) {
        console.error(e);
        UI.notify("Error al cargar la información del usuario.");
    }
}

// Eliminar Usuario
async function eliminarUsuario(id) {
    const confirmar = await UI.confirm(`¿Estás seguro de que deseas eliminar este usuario (ID #${id})? Esta acción no se puede deshacer.`);
    if (!confirmar) return;

    try {
        const res = await fetch(`${API_USUARIOS}/${id}`, {
            method: "DELETE",
            headers: {
                "Accept": "application/json"
            }
        });

        const data = await res.json();

        if (res.ok) {
            await listarUsuarios();
            UI.notify("Usuario eliminado correctamente.");
        } else {
            UI.notify(data.error || data.message || "No se pudo eliminar el usuario.");
        }
    } catch (e) {
        console.error(e);
        UI.notify("Error de conexión al eliminar el usuario.");
    }
}

// Inicializar al cargar el DOM
document.addEventListener("DOMContentLoaded", () => {
    listarUsuarios();
});
