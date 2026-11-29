/* Shared UI: text from the API is inserted as text nodes, never executable HTML. */
(() => {
    'use strict';
    const el = (tag, text, className) => {
        const node = document.createElement(tag);
        if (text != null) node.textContent = String(text);
        if (className) node.className = className;
        return node;
    };
    const link = (text, href, className = 'record-link') => {
        const node = el('a', text, className);
        node.href = href;
        return node;
    };
    const pair = (main, secondary) => {
        const node = el('div');
        node.append(main instanceof Node ? main : el('strong', main));
        if (secondary) node.append(el('span', secondary, 'cell-subtle'));
        return node;
    };
    const badge = value => el('span', value || 'Pendiente', 'status-pill ' + ({pendiente:'pendiente', confirmada:'confirmada', atendido:'atendido', cancelada:'cancelada', administrador:'role-administrador', odontologo:'role-odontologo', paciente:'role-paciente'}[value] || 'confirmada'));
    const money = value => new Intl.NumberFormat('es-PE', {style:'currency', currency:'PEN'}).format(Number(value) || 0);
    const date = value => /^\d{4}-\d{2}-\d{2}/.test(value || '') ? value.slice(0,10).split('-').reverse().join('/') : (value || '—');
    const html = (parts, ...values) => parts.reduce((result, part, index) => result + part + (index < values.length ? String(values[index] ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char])) : ''), '');
    const actions = items => {
        const wrapper = el('div', null, 'row-actions');
        const details = el('details', null, 'more-actions');
        const summary = el('summary');
        const dots = el('i', null, 'fa-solid fa-ellipsis');
        dots.setAttribute('aria-hidden', 'true');
        summary.append(el('span', 'Opciones'), dots);
        summary.setAttribute('role', 'button');
        summary.setAttribute('aria-label', 'Más opciones');
        summary.title = 'Ver acciones del registro';
        summary.setAttribute('aria-expanded', 'false');
        const menu = el('div', null, 'actions-popover');
        items.filter(Boolean).forEach(item => {
            const button = item.href ? link(item.label, item.href, item.danger ? 'danger' : '') : el('button', item.label, item.danger ? 'danger' : '');
            const name = item.label.toLocaleLowerCase('es');
            const icon = name.includes('cancelar') ? 'fa-ban' : name.includes('eliminar') ? 'fa-trash-can' : name.includes('editar') ? 'fa-pen-to-square' : name.includes('reprogramar') ? 'fa-calendar-days' : name.includes('pdf') ? 'fa-file-pdf' : name.includes('historial') ? 'fa-notes-medical' : 'fa-receipt';
            const symbol = el('i', null, 'fa-solid ' + icon);
            symbol.setAttribute('aria-hidden', 'true');
            button.prepend(symbol);
            if (!item.href) button.type = 'button';
            if (item.newTab) { button.target = '_blank'; button.rel = 'noopener'; }
            button.addEventListener('click', () => { details.open = false; item.run?.(); });
            menu.append(button);
        });
        details.append(summary, menu);
        details.addEventListener('toggle', () => {
            summary.setAttribute('aria-expanded', String(details.open));
            if (!details.open) return;
            document.querySelectorAll('.more-actions[open]').forEach(other => { if (other !== details) other.open = false; });
            const rect = summary.getBoundingClientRect();
            const width = menu.offsetWidth;
            const top = rect.bottom + menu.offsetHeight + 8 <= innerHeight ? rect.bottom + 6 : rect.top - menu.offsetHeight - 6;
            menu.style.left = Math.max(8, Math.min(rect.right - width, innerWidth - width - 8)) + 'px';
            menu.style.top = Math.max(8, top) + 'px';
        });
        wrapper.append(details);
        return wrapper;
    };
    const row = cells => {
        const tr = el('tr');
        cells.forEach(value => { const td = el('td'); td.append(value instanceof Node ? value : document.createTextNode(value == null || value === '' ? '—' : String(value))); tr.append(td); });
        return tr;
    };
    const table = (tbody, records, render, empty = 'No se encontraron registros.') => {
        document.querySelectorAll('.more-actions[open]').forEach(d => d.open = false);
        const fragment = document.createDocumentFragment();
        records.forEach(record => fragment.append(row(render(record))));
        if (!records.length) {
            const td = el('td'); td.colSpan = tbody.closest('table').tHead.rows[0].cells.length;
            const box = el('div', null, 'empty-state'); box.append(el('h3', empty), el('p', 'Prueba otra búsqueda o agrega un nuevo registro.')); td.append(box);
            const tr = el('tr'); tr.append(td); fragment.append(tr);
        }
        tbody.replaceChildren(fragment);
    };
    const footer = (tbody, total, page, pages, size, change) => {
        const parent = tbody.closest('.table-container');
        if (!parent) return;
        let bar = parent.querySelector('.table-footer');
        if (!bar) { bar = el('div', null, 'table-footer'); parent.append(bar); }
        const first = total ? (page - 1) * size + 1 : 0;
        bar.replaceChildren(el('span', `${first}–${Math.min(page * size, total)} de ${total} registros`));
        const controls = el('div', null, 'pager-controls');
        const previous = el('button', 'Anterior'); previous.type = 'button'; previous.disabled = page <= 1; previous.onclick = () => change(page - 1);
        const next = el('button', 'Siguiente'); next.type = 'button'; next.disabled = page >= pages; next.onclick = () => change(page + 1);
        controls.append(previous, el('span', `${page} / ${pages}`), next); bar.append(controls);
    };
    // Small catalogues are fetched once, then searched/paged without extra requests.
    const localTable = (tbody, records, render, query = '', page = 1) => {
        const search = query.trim().toLocaleLowerCase('es');
        const filtered = records.filter(r => JSON.stringify(r).toLocaleLowerCase('es').includes(search));
        const pages = Math.max(1, Math.ceil(filtered.length / 12)); page = Math.max(1, Math.min(page, pages));
        table(tbody, filtered.slice((page - 1) * 12, page * 12), render);
        footer(tbody, filtered.length, page, pages, 12, next => localTable(tbody, records, render, query, next));
    };
    const notify = message => {
        const region = document.getElementById('toastRegion');
        const toast = el('div', null, 'toast'); const close = el('button', '×'); close.type='button'; close.setAttribute('aria-label', 'Cerrar aviso'); close.onclick = () => toast.remove();
        toast.append(el('span', message), close); region.append(toast);
        setTimeout(() => toast.remove(), 6000);
    };
    const confirmAction = message => new Promise(resolve => {
        const dialog = document.getElementById('confirmDialog');
        document.getElementById('confirmMessage').textContent = message;
        const finish = value => { dialog.close(); resolve(value); };
        document.getElementById('confirmNo').onclick = () => finish(false);
        document.getElementById('confirmYes').onclick = () => finish(true);
        dialog.oncancel = event => { event.preventDefault(); finish(false); };
        dialog.showModal(); document.getElementById('confirmNo').focus();
    });
    const nativeFetch = window.fetch.bind(window);
    window.fetch = async (input, init = {}) => {
        const request = input instanceof Request ? input : null;
        const url = new URL(request ? request.url : input, location.href);
        if (url.origin !== location.origin || !url.pathname.startsWith('/api/')) return nativeFetch(input, init);
        const headers = new Headers(init.headers || request?.headers);
        headers.set('Accept', 'application/json'); headers.set('X-Requested-With', 'XMLHttpRequest');
        headers.set('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
        const response = await nativeFetch(input, {...init, headers, credentials:'same-origin'});
        if (response.status === 401 || response.status === 419) { location.assign('/login'); throw new Error('Tu sesión terminó. Vuelve a iniciar sesión.'); }
        return response;
    };
    const json = async url => {
        const response = await fetch(url);
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'No se pudo cargar la información.');
        return data;
    };
    const loadTable = async (tbody, load) => {
        try { tbody.setAttribute('aria-busy', 'true'); await load(); }
        catch (error) {
            const td = el('td', error.message, 'table-error'); td.colSpan = tbody.closest('table').tHead.rows[0].cells.length;
            const retry = el('button', 'Reintentar', 'btn secondary'); retry.onclick = () => loadTable(tbody, load); td.append(retry); const tr=el('tr'); tr.append(td); tbody.replaceChildren(tr);
        } finally { tbody.removeAttribute('aria-busy'); }
    };
    window.UI = {el, link, pair, badge, money, date, html, actions, row, table, footer, localTable, notify, confirm:confirmAction, json, loadTable};
    const toggle = document.getElementById('btnToggleSidebar'), sidebar = document.getElementById('sidebar'), overlay = document.getElementById('sidebarOverlay');
    const mobile = matchMedia('(max-width:900px)');
    const sidebarAccess = () => { sidebar.inert = mobile.matches && !sidebar.classList.contains('active'); };
    sidebarAccess(); mobile.addEventListener('change',sidebarAccess);
    const closeSidebar = () => { sidebar.classList.remove('active'); overlay.classList.remove('active'); toggle.setAttribute('aria-expanded','false'); sidebarAccess(); };
    toggle.addEventListener('click', () => { const open=sidebar.classList.toggle('active'); overlay.classList.toggle('active',open); toggle.setAttribute('aria-expanded',String(open)); sidebarAccess(); });
    overlay.addEventListener('click',closeSidebar);
    document.addEventListener('click', event => document.querySelectorAll('.more-actions[open]').forEach(d => {if(!d.contains(event.target)) d.open=false;}));
    window.addEventListener('resize', () => document.querySelectorAll('.more-actions[open]').forEach(d => d.open=false));
    document.addEventListener('scroll', () => document.querySelectorAll('.more-actions[open]').forEach(d => d.open=false), true);
    document.addEventListener('keydown', event => {if(event.key==='Escape'){closeSidebar(); document.querySelectorAll('.more-actions[open]').forEach(d => d.open=false);}});
    document.addEventListener('DOMContentLoaded', () => {
        // Match the API plain-text policy before a module saves its modal.
        document.addEventListener('click', event => {
            const button = event.target.closest('button[id^="guardar"],button[id^="btnGuardar"]');
            const modal = button?.closest('.modal');
            if (!modal) return;
            const decoder = document.createElement('textarea');
            const invalid = [...modal.querySelectorAll('input[type="text"],textarea')].find(field => {
                if (field.disabled) return false;
                let value = field.value;
                for (let i = 0; i < 3; i++) { decoder.innerHTML = value; value = decoder.value; }
                return /[<>\u0000-\u0008\u000b\u000c\u000e-\u001f\u007f]/.test(value);
            });
            if (!invalid) return;
            event.preventDefault(); event.stopImmediatePropagation();
            const message = 'Este campo solo admite texto simple, sin etiquetas HTML ni scripts.';
            const alert = modal.querySelector('[id^="alerta"]');
            if (alert) { alert.textContent = message; alert.style.display = 'block'; alert.setAttribute('role', 'alert'); }
            else notify(message);
            invalid.classList.add('input-error'); invalid.focus();
        }, true);
        // Existing module forms keep their event handlers and gain keyboard support.
        document.querySelectorAll('.modal').forEach(modal => {
            modal.setAttribute('role','dialog'); modal.setAttribute('aria-modal','true');
            const title=modal.querySelector('.modal-header h2'); if(title){if(!title.id)title.id=modal.id+'Title';modal.setAttribute('aria-labelledby',title.id);}
            const close=modal.querySelector('.modal-header span[id], .modal-header .cerrar-modal-hist');
            if(close){close.setAttribute('role','button');close.setAttribute('tabindex','0');close.setAttribute('aria-label','Cerrar formulario');close.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();close.click();}});}
            let previous=null;
            new MutationObserver(() => {
                if(modal.style.display==='flex'||modal.style.display==='block'){previous=document.activeElement;requestAnimationFrame(()=>modal.querySelector('input:not([disabled]):not([type="hidden"]),select,button')?.focus());}
                else if(previous){previous.focus();previous=null;}
            }).observe(modal,{attributes:true,attributeFilter:['style']});
            modal.addEventListener('keydown', event => {
                if(event.key!=='Tab')return;
                const fields=[...modal.querySelectorAll('button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea,a[href],[tabindex="0"]')].filter(n=>n.getClientRects().length);
                const first=fields[0],last=fields[fields.length-1];
                if(event.shiftKey&&document.activeElement===first){event.preventDefault();last?.focus();}else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first?.focus();}
            });
        });
    });
})();
