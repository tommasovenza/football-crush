// Il banner dei messaggi (layout/partials/_banner) sparisce dopo 3 secondi.
document.querySelectorAll('[data-banner]').forEach(banner => setTimeout(() => banner.remove(), 3000))
