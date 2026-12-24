// Registra public/sw.js. Funziona solo in HTTPS o su localhost.
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(error => console.warn('Service worker non registrato:', error))
}
