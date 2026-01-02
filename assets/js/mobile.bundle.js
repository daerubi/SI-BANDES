/**
 * SI-BANDES Mobile Bridge
 * Modern integration for Geotagging & OCR
 */

const MobileBridge = {
    // 1. OCR Functionality using Tesseract.js
    scanKTP: async (imageBase64, onProgress) => {
        try {
            console.log("Starting OCR Scan...");
            const worker = await Tesseract.createWorker('ind', 1, {
                logger: m => {
                    if (onProgress) onProgress(m);
                }
            });

            const { data: { text } } = await worker.recognize(imageBase64);
            await worker.terminate();

            // Basic extraction logic for NIK (16 digits)
            const nikMatch = text.match(/\d{16}/);
            const nik = nikMatch ? nikMatch[0] : null;

            return {
                raw: text,
                nik: nik
            };
        } catch (error) {
            console.error("OCR Error:", error);
            return null;
        }
    },

    // 2. Geolocation with Geotagging
    getGeotag: () => {
        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                reject("Geolocation not supported");
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    resolve({
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude,
                        acc: pos.coords.accuracy,
                        time: new Date().toISOString()
                    });
                },
                (err) => reject(err),
                { enableHighAccuracy: true, timeout: 5000 }
            );
        });
    },

    // 3. UI Helper: Auto-fill Coordinates
    autoFillGPS: async (latId, lngId) => {
        try {
            const tag = await MobileBridge.getGeotag();
            document.getElementById(latId).value = tag.lat.toFixed(7);
            document.getElementById(lngId).value = tag.lng.toFixed(7);
            return tag;
        } catch (e) {
            console.warn("GPS Auto-fill failed:", e);
        }
    }
};

window.MobileBridge = MobileBridge;
console.log('🚀 SI-BANDES Mobile Bridge Activated');
