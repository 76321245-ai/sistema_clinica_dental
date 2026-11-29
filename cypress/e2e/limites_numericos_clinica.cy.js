function iniciarSesionAdmin() {
    cy.session('admin-clinica', () => {
        cy.visit('/login');
        cy.get('#email').clear().type('mariluortegaloayza8@gmail.com');
        cy.get('#password').clear().type('password');
        cy.get('button[type="submit"]').click();
        cy.url().should('not.include', '/login');
    });
}

describe('Validación de límites numéricos en Clínica Odontológica (clinica-api)', () => {
    beforeEach(() => {
        iniciarSesionAdmin();
    });

    it('Actividad N° 1: Previene múltiples puntos decimales en Importe del módulo Pagos (2..5 -> 2.5)', () => {
        cy.visit('/pagos');
        cy.get('#btnNuevo').should('be.visible').click();
        cy.get('#modalPago').should('be.visible');

        cy.get('#importe')
            .clear()
            .type('2..5')
            .should('have.value', '2.5');

        cy.screenshot('actividad1_pagos_decimales', { capture: 'runner', overwrite: true });

        cy.get('#importe')
            .clear()
            .type('150..75')
            .should('have.value', '150.75');

        cy.get('#importe')
            .clear()
            .type('150...25.9')
            .should('have.value', '150.259');
    });

    it('Actividad N° 1: Previene múltiples puntos decimales en Costo (Tratamientos) y Tarifa (Odontólogos)', () => {
        cy.intercept('GET', '/api/tratamientos*').as('getTratamientos');
        cy.visit('/tratamientos');
        cy.wait('@getTratamientos');
        cy.get('#btnNuevo').should('be.visible').click();
        cy.get('#modalTratamiento').should('be.visible');

        cy.get('#costo')
            .clear()
            .type('2..5')
            .should('have.value', '2.5');

        cy.screenshot('actividad1_tratamientos_decimales', { capture: 'runner', overwrite: true });

        cy.get('#costo')
            .clear()
            .type('350...80')
            .should('have.value', '350.80');

        cy.intercept('GET', '/api/odontologos*').as('getOdontologos');
        cy.visit('/odontologos');
        cy.wait('@getOdontologos');
        cy.get('#btnNuevo').should('be.visible').click();
        cy.get('#modalOdontologo').should('be.visible');

        cy.get('#tarifa')
            .clear()
            .type('120..50')
            .should('have.value', '120.50')
            .should('not.have.class', 'input-error');

        cy.screenshot('actividad1_odontologos_decimales', { capture: 'runner', overwrite: true });
    });

    it('Actividad N° 2: Normaliza ceros iniciales en Cuota e Importe del módulo Pagos (0005 -> 5)', () => {
        cy.visit('/pagos');
        cy.get('#btnNuevo').should('be.visible').click();
        cy.get('#modalPago').should('be.visible');

        cy.get('#cuota')
            .clear()
            .type('0005')
            .should('have.value', '5');

        cy.get('#importe')
            .clear()
            .type('0005')
            .should('have.value', '5');

        cy.screenshot('actividad2_pagos_ceros', { capture: 'runner', overwrite: true });

        cy.get('#importe')
            .clear()
            .type('000150.50')
            .should('have.value', '150.50');

        cy.get('#importe')
            .clear()
            .type('000.5')
            .should('have.value', '0.5');

        cy.get('#importe')
            .clear()
            .type('0000')
            .should('have.value', '0');
    });

    it('Actividad N° 2: Normaliza ceros iniciales en Costo (Tratamientos) y Tarifa (Odontólogos)', () => {
        cy.intercept('GET', '/api/tratamientos*').as('getTratamientos');
        cy.visit('/tratamientos');
        cy.wait('@getTratamientos');
        cy.get('#btnNuevo').should('be.visible').click();
        cy.get('#modalTratamiento').should('be.visible');

        cy.get('#costo')
            .clear()
            .type('0005')
            .should('have.value', '5');

        cy.screenshot('actividad2_tratamientos_ceros', { capture: 'runner', overwrite: true });

        cy.get('#costo')
            .clear()
            .type('000250')
            .should('have.value', '250');

        cy.intercept('GET', '/api/odontologos*').as('getOdontologos');
        cy.visit('/odontologos');
        cy.wait('@getOdontologos');
        cy.get('#btnNuevo').should('be.visible').click();
        cy.get('#modalOdontologo').should('be.visible');

        cy.get('#tarifa')
            .clear()
            .type('0005')
            .should('have.value', '5')
            .should('not.have.class', 'input-error');

        cy.screenshot('actividad2_odontologos_ceros', { capture: 'runner', overwrite: true });

        cy.get('#tarifa')
            .clear()
            .type('000120')
            .should('have.value', '120');
    });
});
