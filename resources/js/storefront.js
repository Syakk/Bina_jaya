import Alpine from 'alpinejs';
import registerSubmitFeedback from './ui/submit-feedback';
import registerPageEffects from './ui/page-effects';

window.Alpine = Alpine;

Alpine.start();
registerSubmitFeedback();
registerPageEffects();

document.addEventListener('DOMContentLoaded', () => {
    const deliveryLocationSelect = document.querySelector('[data-delivery-location-select]');
    const deliveryAddress = document.querySelector('[data-delivery-address]');
    if (deliveryLocationSelect && deliveryAddress) {
        const deliveryMapPreview = document.querySelector('[data-delivery-map-preview]');
        if (deliveryLocationSelect.value !== '') {
            const selectedLocation = deliveryLocationSelect.selectedOptions[0];
            deliveryAddress.value = selectedLocation.dataset.address ?? deliveryAddress.value;
            deliveryAddress.readOnly = true;
            document.querySelector('[data-location-latitude]').value = selectedLocation.dataset.latitude ?? '';
            document.querySelector('[data-location-longitude]').value = selectedLocation.dataset.longitude ?? '';
        }
        const updateDeliveryMapPreview = () => {
            const selectedLocation = deliveryLocationSelect.selectedOptions[0];
            const latitude = selectedLocation?.dataset.latitude;
            const longitude = selectedLocation?.dataset.longitude;
            const mapQuery = deliveryLocationSelect.value !== '' && latitude && longitude
                ? `${latitude},${longitude}`
                : deliveryAddress.value.trim();

            if (!mapQuery) {
                deliveryMapPreview.classList.add('hidden');
                return;
            }

            deliveryMapPreview.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(mapQuery)}`;
            deliveryMapPreview.classList.remove('hidden');
        };

        deliveryLocationSelect.addEventListener('change', () => {
            const selectedLocation = deliveryLocationSelect.selectedOptions[0];
            if (deliveryLocationSelect.value !== '') {
                deliveryAddress.value = selectedLocation.dataset.address ?? '';
                deliveryAddress.readOnly = true;
                document.querySelector('[data-location-latitude]').value = selectedLocation.dataset.latitude ?? '';
                document.querySelector('[data-location-longitude]').value = selectedLocation.dataset.longitude ?? '';
            } else {
                deliveryAddress.value = '';
                deliveryAddress.readOnly = false;
                document.querySelector('[data-location-latitude]').value = '';
                document.querySelector('[data-location-longitude]').value = '';
            }

            document.querySelector('[data-location-latitude]').dispatchEvent(new Event('input', { bubbles: true }));
            document.querySelector('[data-location-longitude]').dispatchEvent(new Event('input', { bubbles: true }));
            updateDeliveryMapPreview();
        });
        deliveryAddress.addEventListener('input', updateDeliveryMapPreview);
        updateDeliveryMapPreview();
    }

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

                const placeCoordinateMatches = Array.from(parsedUrl.href.matchAll(/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/g));
                let coordinateMatch = placeCoordinateMatches.at(-1) ?? null;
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

        picker.querySelector('[data-use-current-location]').addEventListener('click', () => {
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
                const messages = {
                    1: 'Izin lokasi ditolak. Izinkan akses lokasi di browser atau tulis alamat lengkap secara manual.',
                    2: 'Lokasi perangkat tidak tersedia. Coba lagi atau tulis alamat lengkap secara manual.',
                    3: 'Permintaan lokasi terlalu lama. Coba lagi atau tulis alamat lengkap secara manual.',
                };
                message.textContent = messages[error.code] ?? 'Lokasi tidak dapat diambil. Tulis alamat lengkap secara manual.';
            }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 });
        });
    });

    const quoteForm = document.querySelector('[data-delivery-quote]');
    if (quoteForm) {
        const latitude = quoteForm.querySelector('[data-location-latitude]');
        const longitude = quoteForm.querySelector('[data-location-longitude]');
        const calculateQuote = () => {
            const fulfillment = quoteForm.querySelector('[name="fulfillment"]:checked')?.value;
            let fee = 0;
            let distanceKm = null;
            let message = '';

            if (fulfillment === 'delivery') {
                const originLatitude = quoteForm.dataset.originLatitude === '' ? Number.NaN : Number(quoteForm.dataset.originLatitude);
                const originLongitude = quoteForm.dataset.originLongitude === '' ? Number.NaN : Number(quoteForm.dataset.originLongitude);
                const destinationLatitude = Number(latitude.value);
                const destinationLongitude = Number(longitude.value);
                if (!latitude.value || !longitude.value || !Number.isFinite(originLatitude) || !Number.isFinite(originLongitude)) {
                    message = !Number.isFinite(originLatitude) || !Number.isFinite(originLongitude)
                        ? 'Titik asal toko belum diatur oleh owner.'
                        : 'Tentukan titik tujuan untuk menghitung ongkir.';
                } else {
                    const radians = (degrees) => degrees * Math.PI / 180;
                    const latitudeDifference = radians(destinationLatitude - originLatitude);
                    const longitudeDifference = radians(destinationLongitude - originLongitude);
                    const haversine = Math.sin(latitudeDifference / 2) ** 2
                        + Math.cos(radians(originLatitude)) * Math.cos(radians(destinationLatitude)) * Math.sin(longitudeDifference / 2) ** 2;
                    distanceKm = 6371.0088 * 2 * Math.asin(Math.sqrt(Math.min(1, Math.max(0, haversine))));
                    if (distanceKm <= 3) {
                        fee = Number(quoteForm.dataset.feeUpTo3);
                    } else if (distanceKm <= 8 && quoteForm.dataset.feeUpTo8 !== '') {
                        fee = Number(quoteForm.dataset.feeUpTo8);
                    } else if (distanceKm <= 15 && quoteForm.dataset.feeUpTo15 !== '') {
                        fee = Number(quoteForm.dataset.feeUpTo15);
                    } else {
                        message = distanceKm > 15 ? 'Tujuan berada di luar jangkauan 15 km.' : 'Tarif rentang ini belum ditetapkan toko.';
                    }
                }
            }

            quoteForm.dispatchEvent(new CustomEvent('delivery-quote-updated', {
                detail: { fee, distanceKm: distanceKm === null ? null : Number(distanceKm.toFixed(2)), message },
            }));
        };
        latitude.addEventListener('input', calculateQuote);
        longitude.addEventListener('input', calculateQuote);
        quoteForm.addEventListener('recalculate-delivery-quote', calculateQuote);
        quoteForm.querySelectorAll('[name="fulfillment"]').forEach((input) => input.addEventListener('change', calculateQuote));
        calculateQuote();
    }
});
