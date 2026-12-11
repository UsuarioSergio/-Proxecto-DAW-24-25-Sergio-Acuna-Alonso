document.addEventListener('DOMContentLoaded', () => {
    initCatalogoAjax();
    initPanelProveedorAjax();
    initResenaAjax();
});

/* ==========================================================================
   1. CATÁLOGO DE PROVEDORES (provedores.php)
   ========================================================================== */
function initCatalogoAjax() {
    const form = document.querySelector('.filters-sidebar form');
    const grid = document.querySelector('.providers-grid');
    if (!form || !grid) return;

    let debounceTimer = null;

    const buscarResultados = async () => {
        const params = new URLSearchParams(new FormData(form));
        params.set('ajax', '1');

        try {
            const resp = await fetch(`provedores.php?${params.toString()}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await resp.json();

            if (!resp.ok || !Array.isArray(data.servicios)) {
                throw new Error(data.mensaje || 'Resposta non válida');
            }

            if (data.servicios.length === 0) {
                grid.innerHTML = `
                    <div style="grid-column:1/-1; background:white; border:1px solid var(--border); border-radius:12px; padding:30px; text-align:center;">
                        <p style="color:var(--text-muted);">Non se atoparon servizos cos filtros seleccionados.</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = data.servicios.map(renderTarjetaCatalogo).join('');
        } catch (err) {
            console.error('Erro ao filtrar servizos por AJAX:', err);
        }
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        buscarResultados();
    });

    document.getElementById('categoria')?.addEventListener('change', buscarResultados);
    document.getElementById('precio_max')?.addEventListener('change', buscarResultados);
    document.getElementById('search-input')?.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(buscarResultados, 250);
    });
}

function renderTarjetaCatalogo(item) {
    const portada = item.url_archivo
        ? item.url_archivo
        : 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80';

    const badge = item.destacado
        ? `<span class="badge" style="position:absolute; top:12px; left:12px; background:var(--primary); color:white; padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:700;">Destacado</span>`
        : '';

    const precio = Number(item.precio || 0).toFixed(2).replace('.', ',');
    const valoracion = item.media_puntos
        ? `⭐ ${escapeHtml(item.media_puntos)} (${Number(item.total_resenas || 0)})`
        : '⭐ Novo';

    return `
        <article class="provider-card">
            <div class="card-image" style="position:relative; background-image: url('${escapeAttr(portada)}');">
                ${badge}
            </div>
            <div class="card-body">
                <span class="category-tag" style="font-size:0.75rem; color:var(--primary); font-weight:700; text-transform:uppercase;">
                    ${escapeHtml(item.nombre_categoria)}
                </span>
                <h2>${escapeHtml(item.titulo)}</h2>
                <p class="location-text" style="font-size:0.85rem; color:var(--text-muted); margin:4px 0 8px;">
                    🏢 ${escapeHtml(item.nombre_comercial)} · 📍 ${escapeHtml(item.ubicacion)}
                </p>
                <p class="description" style="font-size:0.88rem; margin-bottom:14px; flex-grow:1;">
                    ${escapeHtml(recortarTexto(item.descripcion, 110))}
                </p>
                <div class="card-footer" style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border); padding-top:12px; gap:10px;">
                    <div>
                        <strong style="display:block; color:var(--primary-dark); font-size:1.05rem;">${precio} €</strong>
                        <span class="rating" style="font-size:0.8rem; color:var(--text-muted);">${valoracion}</span>
                    </div>
                    <a href="detalle-servicio.php?id=${Number(item.id_servicio)}" class="btn-primary" style="padding:7px 14px; font-size:0.85rem;">Ver Detalle</a>
                </div>
            </div>
        </article>
    `;
}

/* ==========================================================================
   2. PANEL DE PROVEDOR CRUD (panel-provedor.php)
   ========================================================================== */
function initPanelProveedorAjax() {
    const form = document.getElementById('service-form');
    const wrapper = document.querySelector('.services-wrapper');
    const alertBox = document.getElementById('panel-alert');
    if (!form || !wrapper) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        formData.append('ajax', '1');

        try {
            const resp = await fetch('acciones/crud_servicios.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await resp.json();

            if (!resp.ok || !data.ok) {
                mostrarAlerta(alertBox, data.mensaje || 'Non se puido gardar o servizo.', 'error');
                return;
            }

            mostrarAlerta(alertBox, data.mensaje || 'Servizo gardado correctamente.', 'success');
            resetForm();
            await recargarServizosPanel(wrapper);
        } catch (err) {
            console.error('Erro no CRUD AJAX:', err);
            mostrarAlerta(alertBox, 'Erro de comunicación co servidor.', 'error');
        }
    });

    wrapper.addEventListener('click', async (e) => {
        const editBtn = e.target.closest('.btn-edit-service');
        if (editBtn) {
            const raw = editBtn.getAttribute('data-service');
            if (raw) {
                editService(JSON.parse(raw));
            }
            return;
        }

        const deleteBtn = e.target.closest('.btn-delete-service');
        if (deleteBtn) {
            const id = deleteBtn.getAttribute('data-id');
            if (!id) return;
            if (!confirm('Seguro que queres eliminar este servizo?')) return;

            const body = new URLSearchParams({
                accion: 'borrar',
                id: String(id),
                ajax: '1'
            });

            try {
                const resp = await fetch('acciones/crud_servicios.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: body.toString()
                });
                const data = await resp.json();

                if (!resp.ok || !data.ok) {
                    mostrarAlerta(alertBox, data.mensaje || 'Non se puido borrar o servizo.', 'error');
                    return;
                }

                mostrarAlerta(alertBox, data.mensaje || 'Servizo eliminado.', 'success');
                await recargarServizosPanel(wrapper);
            } catch (err) {
                console.error('Erro ao borrar servizo por AJAX:', err);
                mostrarAlerta(alertBox, 'Erro de comunicación ao borrar.', 'error');
            }
        }
    });
}

async function recargarServizosPanel(wrapper) {
    try {
        const resp = await fetch('acciones/crud_servicios.php?accion=listar&ajax=1', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await resp.json();
        if (!resp.ok || !Array.isArray(data.servicios)) return;

        const heading = document.querySelector('.panel-card:last-child .card-header h3');
        if (heading) {
            heading.textContent = `📋 Servizos Publicados (${data.servicios.length})`;
        }

        if (data.servicios.length === 0) {
            wrapper.innerHTML = `<p style="color:var(--text-muted); font-size:0.9rem;">Aínda non publicaches ningún servizo.</p>`;
            return;
        }

        wrapper.innerHTML = data.servicios.map(srv => {
            const precio = Number(srv.precio || 0).toFixed(2).replace('.', ',');
            const jsonAttr = escapeAttr(JSON.stringify(srv));
            const thumb = srv.url_archivo ? escapeAttr(srv.url_archivo) : '';

            return `
                <article class="service-item" data-service-id="${Number(srv.id_servicio)}">
                    <div class="service-thumb" style="background-image: url('${thumb}');"></div>
                    <div class="service-info">
                        <span style="font-size:0.7rem; color:var(--primary); font-weight:700; text-transform:uppercase;">
                            ${escapeHtml(srv.nombre_categoria)}
                        </span>
                        <h4>${escapeHtml(srv.titulo)}</h4>
                        <p style="font-weight:700; color:var(--primary-dark);">${precio} €</p>
                        <p style="font-size:0.8rem; color:var(--text-muted);">${escapeHtml(srv.descripcion)}</p>
                    </div>
                    <div class="service-actions">
                        <button type="button" class="btn-icon btn-edit-service" data-service="${jsonAttr}">✏️ Editar</button>
                        <button type="button" class="btn-icon btn-delete-service" data-id="${Number(srv.id_servicio)}" style="color:#c53030;">🗑️ Borrar</button>
                    </div>
                </article>
            `;
        }).join('');
    } catch (err) {
        console.error('Erro ao actualizar listaxe do panel:', err);
    }
}

function editService(srv) {
    document.getElementById('form-title').textContent = '✏️ Editando: ' + (srv.titulo || '');
    document.getElementById('form-accion').value = 'editar';
    document.getElementById('servizo-id').value = srv.id_servicio || '';
    document.getElementById('servizo-nome').value = srv.titulo || '';
    document.getElementById('servizo-categoria').value = srv.id_producto || '';
    document.getElementById('servizo-precio').value = srv.precio || '';
    document.getElementById('servizo-desc').value = srv.descripcion || '';
    window.scrollTo({ top: 100, behavior: 'smooth' });
}

function resetForm() {
    const title = document.getElementById('form-title');
    const accion = document.getElementById('form-accion');
    const idInput = document.getElementById('servizo-id');
    const form = document.getElementById('service-form');

    if (title) title.textContent = '➕ Engadir Novo Servizo ou Producto';
    if (accion) accion.value = 'crear';
    if (idInput) idInput.value = '';
    if (form) form.reset();
}

/* ==========================================================================
   3. RESEÑAS EN DETALLE DE SERVIZO (detalle-servicio.php)
   ========================================================================== */
function initResenaAjax() {
    const form = document.querySelector('form[action="acciones/gardar_resena.php"]');
    const lista = document.querySelector('.reviews-list');
    if (!form || !lista) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        formData.append('ajax', '1');

        try {
            const resp = await fetch('acciones/gardar_resena.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await resp.json();

            if (!resp.ok || !data.ok || !data.resena) {
                alert(data.mensaje || 'Non se puido gardar a reseña.');
                return;
            }

            const estrellas = '⭐'.repeat(Math.max(1, Math.min(5, Number(data.resena.puntuacion) || 5)));
            const nuevaResena = document.createElement('div');
            nuevaResena.style.cssText = 'padding:14px 0; border-bottom:1px solid var(--border);';
            nuevaResena.innerHTML = `
                <strong>${escapeHtml(data.resena.nombre)}</strong> · <span>${estrellas}</span>
                <p style="margin-top:5px;">${escapeHtml(data.resena.comentario)}</p>
            `;

            const emptyMsg = lista.querySelector('p');
            if (emptyMsg && emptyMsg.textContent.includes('Aínda non hai reseñas')) {
                emptyMsg.remove();
            }

            lista.prepend(nuevaResena);
            form.reset();
        } catch (err) {
            console.error('Erro ao enviar reseña por AJAX:', err);
        }
    });
}

/* ==========================================================================
   UTILIDADES
   ========================================================================== */
function mostrarAlerta(container, mensaje, tipo = 'success') {
    if (!container) {
        alert(mensaje);
        return;
    }
    const isError = tipo === 'error';
    container.innerHTML = `
        <div style="
            background:${isError ? '#fff5f5' : '#f0fff4'};
            color:${isError ? '#c53030' : '#22543d'};
            border:1px solid ${isError ? '#feb2b2' : '#9ae6b4'};
            padding:12px 14px;
            border-radius:8px;
            margin-bottom:15px;
            font-size:0.9rem;
        ">
            ${escapeHtml(mensaje)}
        </div>
    `;
}

function recortarTexto(texto, maxLen) {
    const str = String(texto ?? '');
    return str.length > maxLen ? str.slice(0, maxLen) + '...' : str;
}

function escapeHtml(texto) {
    return String(texto ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function escapeAttr(texto) {
    return escapeHtml(texto).replace(/`/g, '&#096;');
}