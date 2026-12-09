self.addEventListener("install", event => {
    self.skipWaiting();
});

self.addEventListener("activate", event => {
    event.waitUntil(self.clients.claim());
});

self.addEventListener("fetch", event => {
    event.respondWith(
        fetch(event.request).catch(() => {
            return new Response("Sin conexion o recurso no disponible", {
                status: 503,
                headers: { "Content-Type": "text/plain" }
            });
        })
    );
});