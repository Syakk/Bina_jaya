export default function registerLocationPicker() {
    const initializeLocationPickers = () => {
        document.querySelectorAll('[data-location-picker]').forEach((picker) => {
            const latitude = picker.querySelector('[data-location-latitude]');
            const longitude = picker.querySelector('[data-location-longitude]');
            const mapLink = picker.querySelector('[data-location-map]');
            const message = picker.querySelector('[data-location-message]');
            const accuracy = picker.querySelector('[data-location-accuracy]');
            const confirmation = picker.querySelector('[data-location-confirmation]');
            const mapsUrlInput = picker.querySelector('[data-google-maps-url]');
            const parseMapsButton = picker.querySelector('[data-parse-google-maps]');
            const mapsMessage = picker.querySelector('[data-google-maps-message]');
            if (!latitude || !longitude || !mapLink || !message || !accuracy) {
                return;
            }

            let previousCoordinates = `${latitude.value}|${longitude.value}`;
            const updateMapLink = () => {
                const currentCoordinates = `${latitude.value}|${longitude.value}`;
                if (currentCoordinates !== previousCoordinates && confirmation) {
                    confirmation.checked = false;
                    confirmation.disabled = true;
                }
                previousCoordinates = currentCoordinates;

                if (latitude.value === '' || longitude.value === '') {
                    mapLink.href = 'https://maps.google.com/';
                    mapLink.classList.add('hidden');
                    accuracy.textContent = '';
                    return;
                }

                const lat = Number(latitude.value);
                const lon = Number(longitude.value);
                if (!Number.isFinite(lat) || !Number.isFinite(lon) || lat < -90 || lat > 90 || lon < -180 || lon > 180) {
                    mapLink.href = 'https://maps.google.com/';
                    mapLink.classList.add('hidden');
                    accuracy.textContent = '';
                    return;
                }

                mapLink.href = `https://www.google.com/maps/search/?api=1&query=${lat},${lon}`;
                mapLink.classList.remove('hidden');
            };

            latitude.addEventListener('input', updateMapLink);
            longitude.addEventListener('input', updateMapLink);

            if (mapsUrlInput && parseMapsButton && mapsMessage) {
                parseMapsButton.addEventListener('click', () => {
                    let parsedUrl;
                    try {
                        parsedUrl = new URL(mapsUrlInput.value.trim());
                    } catch {
                        mapsMessage.textContent = 'Tempel tautan Google Maps yang valid terlebih dahulu.';
                        return;
                    }

                    if (!['google.com', 'www.google.com', 'maps.google.com', 'maps.app.goo.gl', 'goo.gl'].includes(parsedUrl.hostname.toLowerCase())) {
                        mapsMessage.textContent = 'Tautan harus berasal dari Google Maps.';
                        return;
                    }

                    const coordinateMatches = Array.from(parsedUrl.href.matchAll(/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/g));
                    let coordinateMatch = coordinateMatches.at(-1) ?? null;
                    if (!coordinateMatch) {
                        coordinateMatch = parsedUrl.href.match(/@(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/);
                    }

                    if (!coordinateMatch) {
                        for (const key of ['q', 'query', 'll', 'center']) {
                            const value = parsedUrl.searchParams.get(key);
                            const match = value?.match(/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/);
                            if (match) {
                                coordinateMatch = match;
                                break;
                            }
                        }
                    }

                    if (!coordinateMatch) {
                        mapsMessage.textContent = 'Koordinat tidak ditemukan. Gunakan tautan Google Maps lengkap yang memuat posisi pin.';
                        return;
                    }

                    const parsedLatitude = Number(coordinateMatch[1]);
                    const parsedLongitude = Number(coordinateMatch[2]);
                    if (parsedLatitude < -90 || parsedLatitude > 90 || parsedLongitude < -180 || parsedLongitude > 180) {
                        mapsMessage.textContent = 'Koordinat pada tautan tidak valid.';
                        return;
                    }

                    latitude.value = parsedLatitude.toFixed(7);
                    longitude.value = parsedLongitude.toFixed(7);
                    latitude.dispatchEvent(new Event('input', { bubbles: true }));
                    longitude.dispatchEvent(new Event('input', { bubbles: true }));
                    accuracy.textContent = 'Koordinat dari Google Maps berhasil diambil. Buka peta untuk memeriksa pin.';
                    mapsMessage.textContent = 'Koordinat berhasil diisi. Pastikan pin menunjuk ke toko sebelum menyimpan.';
                });
            }

            mapLink.addEventListener('click', () => {
                if (confirmation) {
                    confirmation.disabled = false;
                    message.textContent = 'Periksa titik pada tab Google Maps. Setelah yakin titiknya sesuai, centang konfirmasi.';
                }
            });
            updateMapLink();

            if (latitude.value !== '' && longitude.value !== '') {
                accuracy.textContent = 'Titik lokasi sudah tersimpan. Buka peta untuk memeriksanya sebelum melanjutkan.';
            }

            picker.querySelector('[data-use-current-location]')?.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    message.textContent = 'Browser ini tidak mendukung pengambilan lokasi. Silakan tulis alamat lengkap secara manual.';
                    return;
                }

                if (!window.isSecureContext) {
                    message.textContent = 'Akses lokasi browser memerlukan HTTPS. Silakan tulis alamat lengkap secara manual.';
                    return;
                }

                message.textContent = 'Meminta izin lokasi dari browser…';
                navigator.geolocation.getCurrentPosition((position) => {
                    latitude.value = position.coords.latitude.toFixed(7);
                    longitude.value = position.coords.longitude.toFixed(7);
                    accuracy.textContent = `Perkiraan akurasi lokasi perangkat: ±${Math.round(position.coords.accuracy)} meter.`;
                    latitude.dispatchEvent(new Event('input', { bubbles: true }));
                    longitude.dispatchEvent(new Event('input', { bubbles: true }));
                    message.textContent = picker.dataset.locationContext === 'store'
                        ? 'Lokasi perangkat berhasil diambil. Pastikan owner sedang berada di toko, lalu periksa titik pada peta.'
                        : 'Lokasi berhasil diambil. Buka titik di Google Maps dan cocokkan dengan alamat yang Anda tulis.';
                }, (error) => {
                    const errors = {
                        1: 'Izin lokasi ditolak. Izinkan akses lokasi di browser atau tulis alamat lengkap secara manual.',
                        2: 'Lokasi perangkat tidak tersedia. Coba lagi atau tulis alamat lengkap secara manual.',
                        3: 'Permintaan lokasi terlalu lama. Coba lagi atau tulis alamat lengkap secara manual.',
                    };
                    message.textContent = errors[error.code] ?? 'Lokasi tidak dapat diambil. Tulis alamat lengkap secara manual.';
                }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 });
            });
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeLocationPickers, { once: true });
    } else {
        initializeLocationPickers();
    }
}
