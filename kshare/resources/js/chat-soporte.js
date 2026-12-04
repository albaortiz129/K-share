const chat = document.querySelector('[data-chat-soporte]');
const formulario = chat?.querySelector('[data-soporte-formulario]');

if (formulario) {
    const aviso = chat.querySelector('[data-soporte-aviso]');
    const lista = chat.querySelector('[data-soporte-mensajes]');
    const enlace = chat.querySelector('[data-soporte-conversacion]');
    const contacto = chat.querySelector('[data-soporte-contacto]');
    const boton = formulario.querySelector('button');
    let ultimoId = null;
    let cargando = false;
    let enviando = false;

    function mostrarAviso(texto = '') {
        aviso.textContent = texto;
        aviso.hidden = !texto;
    }

    function burbuja(mensaje) {
        const fila = document.createElement('li');
        fila.className = 'w-fit max-w-[90%] break-words whitespace-pre-wrap rounded-lg px-3 py-2 ' +
            (mensaje.propio ? 'justify-self-end bg-[#fce6ed]' : 'bg-[#f6eff1]');
        // El contenido del mensaje siempre se muestra como texto, nunca como HTML.
        fila.textContent = mensaje.texto;
        return fila;
    }

    async function actualizar() {
        if (!chat.open || document.hidden || cargando || enviando) return;
        cargando = true;

        try {
            const respuesta = await fetch(formulario.action, { headers: { Accept: 'application/json' } });
            if (!respuesta.ok) throw new Error();
            const datos = await respuesta.json();
            if (enviando) return;

            const siguienteId = datos.mensajes.at(-1)?.id ?? 0;
            if (siguienteId !== ultimoId) {
                lista.replaceChildren(...datos.mensajes.map(burbuja));
                lista.hidden = datos.mensajes.length === 0;
                lista.scrollTop = lista.scrollHeight;
                ultimoId = siguienteId;
            }

            const primeraCarga = formulario.hidden;
            enlace.href = datos.conversacion;
            formulario.hidden = false;
            contacto.hidden = true;
            if (primeraCarga) mostrarAviso();
        } catch {
            if (formulario.hidden) mostrarAviso('No se pudo abrir el chat de soporte.');
        } finally {
            cargando = false;
        }
    }

    formulario.addEventListener('submit', async (evento) => {
        evento.preventDefault();
        if (enviando) return;
        enviando = true;
        boton.disabled = true;
        mostrarAviso();

        try {
            const respuesta = await fetch(formulario.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(formulario),
            });
            if (respuesta.status === 429) {
                mostrarAviso('Espera un momento antes de enviar otra consulta.');
                return;
            }
            if (!respuesta.ok) throw new Error();

            const mensaje = await respuesta.json();
            if (mensaje.id !== ultimoId) lista.append(burbuja(mensaje));
            lista.hidden = false;
            lista.scrollTop = lista.scrollHeight;
            // La siguiente consulta vuelve a sincronizar el historial completo.
            ultimoId = null;
            formulario.reset();
            mostrarAviso('Consulta enviada.');
        } catch {
            mostrarAviso('No pudimos confirmar el env\u00edo. Revisa Mensajes antes de intentarlo otra vez.');
        } finally {
            enviando = false;
            boton.disabled = false;
        }
    });

    chat.addEventListener('toggle', actualizar);
    document.addEventListener('visibilitychange', actualizar);
    window.setInterval(actualizar, 8000);
    actualizar();
}
