describe('Suite QA E2E - Clínica Odontológica (clinica-api)', () => {
  const iniciarSesionAdmin = () => {
    cy.visit('/login');
    cy.get('#email').type('mariluortegaloayza8@gmail.com');
    cy.get('#password').type('password');
    cy.get('button[type="submit"]').click();
    cy.contains('¡Bienvenido').should('be.visible');
  };

  it('CP-01: Bloquea rutas protegidas sin sesión activa', () => {
    cy.visit('/pacientes');
    cy.url().should('include', '/login');
    cy.contains('CLÍNICA ODONTOLÓGICA').should('be.visible');
    cy.get('#email').should('be.visible');
    cy.get('#password').should('be.visible');
  });

  it('CP-02: Rechaza credenciales inválidas en el inicio de sesión', () => {
    cy.visit('/login');
    cy.get('#email').type('invalido@clinica.com');
    cy.get('#password').type('clave_erronea');
    cy.get('button[type="submit"]').click();
    cy.get('.alert-error').should('contain', 'Las credenciales no coinciden con nuestros registros.');
  });

  it('CP-03: Inicia sesión como Administrador y carga el Dashboard', () => {
    iniciarSesionAdmin();
    cy.contains('Pacientes').should('be.visible');
    cy.contains('Citas este mes').should('be.visible');
    cy.contains('Tratamientos').should('be.visible');
    cy.contains('Ingresos').should('be.visible');
    cy.get('.sidebar-nav').should('contain', 'Usuarios');
  });

  it('CP-04 (BUG-02): Valida campos vacíos y DNI exacto de 8 dígitos en Pacientes', () => {
    iniciarSesionAdmin();
    cy.intercept('GET', '/api/pacientes').as('getPacientes');
    cy.visit('/pacientes');
    cy.wait('@getPacientes');

    cy.get('#btnNuevo').click();
    cy.get('#idPaciente').clear();
    cy.get('#guardarPaciente').click();
    cy.get('#alertaPaciente').should('contain', 'Complete todos los campos obligatorios.');

    cy.get('#idPaciente').type('9991');
    cy.get('#nompaciente').type('Paciente Prueba Cypress');
    cy.get('#direccion').type('Av. Real 123');
    cy.get('#dni').type('7234567');
    cy.get('#telefono').type('987654321');
    cy.get('#guardarPaciente').click();
    cy.get('#alertaPaciente').should('contain', 'El DNI solo permite exactamente 8 dígitos numéricos.');
  });

  it('CP-05 (BUG-01): Valida campos vacíos y celular exacto de 9 dígitos en Odontólogos', () => {
    iniciarSesionAdmin();
    cy.intercept('GET', '/api/odontologos').as('getOdontologos');
    cy.visit('/odontologos');
    cy.wait('@getOdontologos');

    cy.get('#btnNuevo').click();
    cy.get('#guardarOdontologo').click();
    cy.get('#alertaOdontologo').should('contain', 'Todos los campos son obligatorios.');

    cy.get('#idOdontologo').type('O991');
    cy.get('#nomodontologo').type('Dr. Prueba Cypress');
    cy.get('#especialidad').type('Endodoncia');
    cy.get('#telefono').type('9876543');
    cy.get('#tarifa').type('150');
    cy.get('#guardarOdontologo').click();
    cy.get('#alertaOdontologo').should('contain', 'El número de celular solo permite exactamente 9 dígitos numéricos.');
  });

  it('CP-06: Solicita seleccionar paciente al registrar una Cita sin paciente', () => {
    iniciarSesionAdmin();
    cy.intercept('GET', '/api/citas').as('getCitas');
    cy.visit('/citas');
    cy.wait('@getCitas');

    cy.get('#btnNuevo').click();
    cy.get('#guardarCita').click();
    cy.get('#alertaCita').should('contain', 'Debe seleccionar un paciente.');
  });

  it('CP-07: Valida importe obligatorio y consulta pagos por DNI', () => {
    iniciarSesionAdmin();
    cy.intercept('GET', '/api/pagos').as('getPagos');
    cy.visit('/pagos');
    cy.wait('@getPagos');

    cy.get('#btnNuevo').click();
    cy.get('#guardarPago').click();
    cy.get('#alertaPago').should('contain', 'Debe ingresar el importe del pago.');

    cy.get('#cerrarModal').click();
    cy.intercept('GET', '/api/pagos?dni=12345678').as('buscarDni');
    cy.get('#buscarDniPago').type('12345678');
    cy.get('#btnBuscarDniPago').click();
    cy.wait('@buscarDni');
    cy.get('#tablaPagos').should('contain', '12345678');
  });

  it('CP-08: Navega por los módulos clínicos y cierra sesión de forma segura', () => {
    iniciarSesionAdmin();
    cy.visit('/historial-clinico');
    cy.contains('Historial Clínico').should('be.visible');
    cy.visit('/tratamientos');
    cy.contains('Tratamientos').should('be.visible');
    cy.visit('/reportes');
    cy.contains('Reportes').should('be.visible');
    cy.visit('/usuarios');
    cy.contains('Usuarios').should('be.visible');

    cy.get('.btn-logout').click();
    cy.url().should('include', '/login');
  });
});
