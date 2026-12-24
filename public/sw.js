// Service worker minimo per la PWA. Non salva niente in cache e non intercetta
// le richieste: pagine, pronostici e classifiche arrivano sempre dal server.
self.addEventListener('install', () => self.skipWaiting())
self.addEventListener('activate', event => event.waitUntil(self.clients.claim()))
