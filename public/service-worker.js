// public/service-worker.js

const CACHE_NAME = "tasbih-cache-v1";

// HTML/asset প্রথমবার cache হবে – চাইলে নির্দিষ্ট URL গুলো এখানে দিতে পারো
const OFFLINE_ASSETS = [
    "/",
    "/manifest.json",
    "/icons/icon-192.png",
    "/icons/icon-512.png",
];

// install সময় কিছু asset প্রি-cache করা
self.addEventListener("install", (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(OFFLINE_ASSETS);
        })
    );
    self.skipWaiting();
});

// নতুন version এলে পুরনো cache ডিলিট করা (optional but ভালো)
self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys
                    .filter((key) => key !== CACHE_NAME)
                    .map((key) => caches.delete(key))
            );
        })
    );
    self.clients.claim();
});

// সব request এর জন্য cache-first strategy
self.addEventListener("fetch", (event) => {
    const req = event.request;

    // শুধু GET রিকোয়েস্টগুলা cache করি
    if (req.method !== "GET") return;

    event.respondWith(
        caches.match(req).then((cachedResponse) => {
            if (cachedResponse) {
                // offline হলেও cached version দিয়ে দিবে
                return cachedResponse;
            }

            // নইলে নেটওয়ার্ক থেকে ফেচ করে cache-এ রেখে দেবে
            return fetch(req)
                .then((networkResponse) => {
                    // dynamic HTML/asset cache করা
                    const clone = networkResponse.clone();
                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(req, clone);
                    });
                    return networkResponse;
                })
                .catch(() => {
                    // একদমই offline হলে আর কোনো fallback নাই – ইচ্ছা করলে এখানে
                    // custom offline page return করতে পারো
                });
        })
    );
});
