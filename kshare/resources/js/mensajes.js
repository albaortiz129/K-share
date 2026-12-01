const form = document.querySelector('[data-read-messages]');

if (form) {
    const markAsRead = async () => {
        // Una pestana en segundo plano no cuenta como una conversacion abierta.
        if (document.visibilityState !== 'visible') return;
        document.removeEventListener('visibilitychange', markAsRead);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) return;

            const { unreadCount } = await response.json();
            const icon = document.querySelector('[data-unread-icon]');
            const badge = icon?.querySelector('[data-unread-badge]');
            if (badge) {
                badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                badge.hidden = unreadCount === 0;
                const label = icon.dataset.unreadIcon;
                icon.setAttribute('aria-label', unreadCount ? label + ', ' + unreadCount + ' sin leer' : label);
            }
            form.hidden = true;
        } catch {
            // Si falla la peticion, sigue disponible el boton del formulario.
        }
    };

    document.addEventListener('visibilitychange', markAsRead);
    markAsRead();
}
