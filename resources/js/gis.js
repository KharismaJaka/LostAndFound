import * as L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import { MarkerClusterGroup } from 'leaflet.markercluster';
import 'leaflet.markercluster/dist/MarkerCluster.Default.css';
import { HeatLayer } from 'leaflet.heat';

const UNILA_CENTER = [-5.3645, 105.2434];
const DEFAULT_ZOOM = 16;

function escapeHtml(value) {
    if (value === null || value === undefined) {
        return '';
    }

    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function createPinIcon(color, borderColor = '#ffffff') {
    const svg = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 42" width="30" height="40" aria-hidden="true">
            <path d="M16 1C8.268 1 2 7.268 2 15c0 10.5 14 25.5 14 25.5S30 25.5 30 15C30 7.268 23.732 1 16 1z" fill="${color}" stroke="${borderColor}" stroke-width="2.2"/>
            <circle cx="16" cy="15" r="5.5" fill="#ffffff"/>
        </svg>
    `.trim();

    return L.divIcon({
        html: svg,
        className: 'lf-pin-icon',
        iconSize: [30, 40],
        iconAnchor: [15, 40],
        popupAnchor: [0, -36],
    });
}

function createCenterIcon() {
    const html = `
        <div style="width:20px;height:20px;border-radius:9999px;background:#2563EB;border:3px solid #ffffff;box-shadow:0 2px 8px rgba(15,23,42,0.35);"></div>
    `.trim();

    return L.divIcon({
        html,
        className: 'lf-center-icon',
        iconSize: [20, 20],
        iconAnchor: [10, 10],
        popupAnchor: [0, -12],
    });
}

function createBaseLayers(onTileError) {
    const osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    });

    const satellite = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri &mdash; Esri, Maxar, Earthstar Geographics',
        },
    );

    if (onTileError) {
        osm.on('tileerror', onTileError);
        satellite.on('tileerror', onTileError);
    }

    return {
        osm,
        satellite,
        layersMap: {
            'Peta Jalan (OSM)': osm,
            'Citra Satelit': satellite,
        },
    };
}

function observeMapResize(container, map) {
    setTimeout(() => map.invalidateSize(), 150);

    if (typeof ResizeObserver !== 'undefined') {
        const observer = new ResizeObserver(() => map.invalidateSize());
        observer.observe(container);
    }
}

function initPointPickers() {
    document.querySelectorAll('[data-map-picker]').forEach((root) => {
        const mapEl = root.querySelector('[data-map-canvas]');
        const latInput = root.querySelector('[data-lat-input]');
        const lngInput = root.querySelector('[data-lng-input]');
        const coordsBadge = root.querySelector('[data-coords-display]');
        const statusBox = root.querySelector('[data-map-status]');
        const tileWarning = root.querySelector('[data-tile-warning]');
        const geoBtn = root.querySelector('[data-geo-btn]');
        const resetBtn = root.querySelector('[data-reset-btn]');

        if (!mapEl || !latInput || !lngInput) {
            return;
        }

        const initialLat = parseFloat(latInput.value);
        const initialLng = parseFloat(lngInput.value);
        const hasInitial = Number.isFinite(initialLat) && Number.isFinite(initialLng);

        const map = L.map(mapEl, {
            center: hasInitial ? [initialLat, initialLng] : UNILA_CENTER,
            zoom: hasInitial ? 17 : DEFAULT_ZOOM,
        });

        let tileErrorShown = false;
        const { osm, layersMap } = createBaseLayers(() => {
            if (!tileErrorShown && tileWarning) {
                tileErrorShown = true;
                tileWarning.classList.remove('hidden');
            }
        });

        osm.addTo(map);
        L.control.layers(layersMap, null, { position: 'topright' }).addTo(map);
        observeMapResize(mapEl, map);

        const pinIcon = createPinIcon('#2563EB');
        let marker = null;

        const setStatus = (message, tone = 'info') => {
            if (!statusBox) {
                return;
            }
            statusBox.textContent = message;
            statusBox.className = 'mt-2 text-xs';
            if (tone === 'error') {
                statusBox.classList.add('text-red-600', 'font-medium');
            } else if (tone === 'success') {
                statusBox.classList.add('text-emerald-700', 'font-medium');
            } else {
                statusBox.classList.add('text-slate-600');
            }
        };

        const updateCoordinateUI = (lat, lng) => {
            const fixedLat = Number(lat).toFixed(6);
            const fixedLng = Number(lng).toFixed(6);
            latInput.value = fixedLat;
            lngInput.value = fixedLng;

            if (coordsBadge) {
                coordsBadge.textContent = `${fixedLat}, ${fixedLng}`;
            }

            setStatus('Titik dipilih. Anda dapat menggeser pin atau mengklik lokasi lain jika perlu penyesuaian.', 'success');
        };

        const setPoint = (lat, lng, zoomLevel = null) => {
            if (!marker) {
                marker = L.marker([lat, lng], {
                    draggable: true,
                    icon: pinIcon,
                }).addTo(map);

                marker.on('dragend', () => {
                    const pos = marker.getLatLng();
                    updateCoordinateUI(pos.lat, pos.lng);
                });
            } else {
                marker.setLatLng([lat, lng]);
            }

            if (zoomLevel !== null) {
                map.setView([lat, lng], zoomLevel);
            }

            updateCoordinateUI(lat, lng);
        };

        if (hasInitial) {
            setPoint(initialLat, initialLng);
        }

        map.on('click', (e) => {
            setPoint(e.latlng.lat, e.latlng.lng);
        });

        if (geoBtn) {
            geoBtn.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    setStatus('Browser Anda tidak mendukung fitur Geolocation GPS. Silakan klik langsung pada peta.', 'error');
                    return;
                }

                const originalText = geoBtn.dataset.label || geoBtn.textContent.trim();
                geoBtn.dataset.label = originalText;
                geoBtn.disabled = true;
                geoBtn.textContent = 'Mencari lokasi...';
                setStatus('Meminta izin akses lokasi GPS dari browser...', 'info');

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        geoBtn.disabled = false;
                        geoBtn.textContent = originalText;
                        setPoint(position.coords.latitude, position.coords.longitude, 18);
                    },
                    (error) => {
                        geoBtn.disabled = false;
                        geoBtn.textContent = originalText;

                        const errorMessages = {
                            1: 'Izin lokasi ditolak. Data formulir tetap aman; silakan pilih titik secara manual di peta.',
                            2: 'Sinyal atau informasi lokasi tidak tersedia saat ini. Silakan klik titik di peta secara manual.',
                            3: 'Permintaan lokasi GPS melebihi batas waktu. Silakan coba lagi atau klik titik di peta.',
                        };

                        setStatus(errorMessages[error.code] || 'Gagal mengambil lokasi GPS.', 'error');
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 },
                );
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                if (marker) {
                    map.removeLayer(marker);
                    marker = null;
                }
                latInput.value = '';
                lngInput.value = '';
                if (coordsBadge) {
                    coordsBadge.textContent = 'Belum dipilih';
                }
                map.setView(UNILA_CENTER, DEFAULT_ZOOM);
                setStatus('Titik direset. Klik di mana saja pada peta untuk menentukan koordinat baru.', 'info');
            });
        }
    });
}

function initReadOnlyMaps() {
    document.querySelectorAll('[data-map-readonly]').forEach((root) => {
        const mapEl = root.querySelector('[data-map-canvas]');
        const tileWarning = root.querySelector('[data-tile-warning]');
        if (!mapEl) {
            return;
        }

        const lat = parseFloat(root.dataset.lat || '');
        const lng = parseFloat(root.dataset.lng || '');
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
            return;
        }

        const type = root.dataset.type || 'lost';
        const label = root.dataset.label || 'Lokasi Kejadian';
        const detail = root.dataset.detail || '';

        const map = L.map(mapEl, {
            center: [lat, lng],
            zoom: 17,
        });

        let tileErrorShown = false;
        const { osm, layersMap } = createBaseLayers(() => {
            if (!tileErrorShown && tileWarning) {
                tileErrorShown = true;
                tileWarning.classList.remove('hidden');
            }
        });

        osm.addTo(map);
        L.control.layers(layersMap, null, { position: 'topright' }).addTo(map);
        observeMapResize(mapEl, map);

        const primaryColor = type === 'found' ? '#16A34A' : '#DC2626';
        const primaryMarker = L.marker([lat, lng], {
            icon: createPinIcon(primaryColor),
        }).addTo(map);

        const primaryPopup = `
            <div style="min-width:180px;">
                <p style="font-weight:700;font-size:13px;color:#0F172A;margin:0 0 4px;">${escapeHtml(label)}</p>
                <p style="font-size:11px;color:#475569;margin:0;">${lat.toFixed(6)}, ${lng.toFixed(6)}</p>
                ${detail ? `<p style="font-size:11px;color:#334155;margin:6px 0 0;">${escapeHtml(detail)}</p>` : ''}
            </div>
        `;
        primaryMarker.bindPopup(primaryPopup).openPopup();

        const compareLat = parseFloat(root.dataset.compareLat || '');
        const compareLng = parseFloat(root.dataset.compareLng || '');
        if (Number.isFinite(compareLat) && Number.isFinite(compareLng)) {
            const compareLabel = root.dataset.compareLabel || 'Laporan Tertaut';
            const compareDetail = root.dataset.compareDetail || '';
            const compareColor = (root.dataset.compareType || 'lost') === 'found' ? '#16A34A' : '#DC2626';

            const compareMarker = L.marker([compareLat, compareLng], {
                icon: createPinIcon(compareColor),
            }).addTo(map);

            compareMarker.bindPopup(`
                <div style="min-width:180px;">
                    <p style="font-weight:700;font-size:13px;color:#0F172A;margin:0 0 4px;">${escapeHtml(compareLabel)}</p>
                    <p style="font-size:11px;color:#475569;margin:0;">${compareLat.toFixed(6)}, ${compareLng.toFixed(6)}</p>
                    ${compareDetail ? `<p style="font-size:11px;color:#334155;margin:6px 0 0;">${escapeHtml(compareDetail)}</p>` : ''}
                </div>
            `);

            L.polyline([[lat, lng], [compareLat, compareLng]], {
                color: '#2563EB',
                weight: 2.5,
                dashArray: '6, 6',
            }).addTo(map);

            const bounds = L.latLngBounds([[lat, lng], [compareLat, compareLng]]);
            map.fitBounds(bounds, { padding: [45, 45], maxZoom: 18 });
        }
    });
}

function buildFeaturePopupHtml(props) {
    const isFound = props.type === 'found';
    const badgeBg = isFound ? '#DCFCE7' : '#FEE2E2';
    const badgeText = isFound ? '#166534' : '#991B1B';

    const photoSection = props.photo_url
        ? `<img src="${escapeHtml(props.photo_url)}" alt="${escapeHtml(props.name)}" style="width:100%;height:110px;object-fit:cover;border-radius:8px;margin-bottom:8px;">`
        : `<div style="width:100%;height:68px;background:#F1F5F9;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:11px;color:#64748B;margin-bottom:8px;">Tanpa Foto</div>`;

    const distanceLine = props.distance_meters !== null && props.distance_meters !== undefined
        ? `<p style="margin:4px 0 0;font-size:11px;font-weight:600;color:#2563EB;">Jarak: ~${escapeHtml(props.distance_meters)} meter</p>`
        : '';

    const detailLine = props.location_detail
        ? `<p style="margin:4px 0 0;font-size:11px;color:#475569;">${escapeHtml(props.location_detail)}</p>`
        : '';

    return `
        <div style="width:230px;font-family:Inter,system-ui,sans-serif;">
            ${photoSection}
            <div style="display:flex;flex-wrap:wrap;gap:4px;margin-bottom:6px;">
                <span style="display:inline-block;padding:2px 8px;border-radius:9999px;font-size:10px;font-weight:700;background:${badgeBg};color:${badgeText};">
                    ${escapeHtml(props.type_label)}
                </span>
                <span style="display:inline-block;padding:2px 8px;border-radius:9999px;font-size:10px;font-weight:600;background:#F1F5F9;color:#334155;">
                    ${escapeHtml(props.lifecycle_status_label)}
                </span>
            </div>
            <h4 style="margin:0 0 4px;font-size:13px;font-weight:700;color:#0F172A;line-height:1.3;">${escapeHtml(props.name)}</h4>
            <p style="margin:0;font-size:11px;color:#475569;">Kategori: <strong>${escapeHtml(props.category)}</strong></p>
            <p style="margin:2px 0 0;font-size:11px;color:#475569;">Tanggal: ${escapeHtml(props.event_date_formatted || props.event_date)}</p>
            <p style="margin:2px 0 0;font-size:11px;color:#475569;">Area: ${escapeHtml(props.location)}</p>
            ${detailLine}
            ${distanceLine}
            <div style="margin-top:10px;">
                <a href="${escapeHtml(props.detail_url)}" style="display:inline-flex;align-items:center;justify-content:center;width:100%;padding:6px 10px;border-radius:6px;background:#2563EB;color:#ffffff;font-size:12px;font-weight:600;text-decoration:none;">
                    Lihat Detail
                </a>
            </div>
        </div>
    `.trim();
}

function initMapExplorers() {
    document.querySelectorAll('[data-map-explorer]').forEach((root) => {
        const mapEl = root.querySelector('[data-map-canvas]');
        const filterForm = root.querySelector('[data-map-filters]');
        const loadingBanner = root.querySelector('[data-map-loading]');
        const emptyBanner = root.querySelector('[data-map-empty]');
        const errorBanner = root.querySelector('[data-map-error]');
        const tileWarning = root.querySelector('[data-tile-warning]');
        const countDisplay = root.querySelector('[data-map-count]');
        const listContainer = root.querySelector('[data-map-results-list]');

        const latInput = root.querySelector('[data-radius-lat]');
        const lngInput = root.querySelector('[data-radius-lng]');
        const radiusSelect = root.querySelector('[data-radius-select]');
        const radiusStatus = root.querySelector('[data-radius-status]');
        const pickCenterBtn = root.querySelector('[data-pick-radius-center]');
        const gpsCenterBtn = root.querySelector('[data-gps-radius-center]');
        const clearRadiusBtn = root.querySelector('[data-clear-radius]');
        const heatmapToggle = root.querySelector('[data-heatmap-toggle]');

        if (!mapEl || !filterForm) {
            return;
        }

        const endpoint = root.dataset.endpoint;
        if (!endpoint) {
            return;
        }

        const map = L.map(mapEl, {
            center: UNILA_CENTER,
            zoom: DEFAULT_ZOOM,
        });

        let tileErrorShown = false;
        const { osm, layersMap } = createBaseLayers(() => {
            if (!tileErrorShown && tileWarning) {
                tileErrorShown = true;
                tileWarning.classList.remove('hidden');
            }
        });

        osm.addTo(map);
        L.control.layers(layersMap, null, { position: 'topright' }).addTo(map);
        observeMapResize(mapEl, map);

        const clusterGroup = new MarkerClusterGroup({
            maxClusterRadius: 45,
            spiderfyOnMaxZoom: true,
            showCoverageOnHover: false,
        });
        clusterGroup.addTo(map);

        const lostIcon = createPinIcon('#DC2626');
        const foundIcon = createPinIcon('#16A34A');
        const centerIcon = createCenterIcon();

        let radiusCircle = null;
        let radiusMarker = null;
        let heatLayer = null;
        let pickingRadiusCenter = false;
        let lastFeatures = [];

        const syncHeatmap = () => {
            if (heatLayer) {
                map.removeLayer(heatLayer);
                heatLayer = null;
            }

            if (!heatmapToggle || !heatmapToggle.checked || lastFeatures.length === 0) {
                return;
            }

            const points = lastFeatures.map((feature) => {
                const [lng, lat] = feature.geometry.coordinates;
                const weight = feature.properties.type === 'lost' ? 1.0 : 0.65;
                return [lat, lng, weight];
            });

            heatLayer = new HeatLayer(points, {
                radius: 28,
                blur: 18,
                maxZoom: 18,
                minOpacity: 0.45,
            }).addTo(map);
        };

        const updateRadiusVisuals = () => {
            if (radiusCircle) {
                map.removeLayer(radiusCircle);
                radiusCircle = null;
            }
            if (radiusMarker) {
                map.removeLayer(radiusMarker);
                radiusMarker = null;
            }

            const lat = parseFloat(latInput?.value || '');
            const lng = parseFloat(lngInput?.value || '');
            const radius = parseInt(radiusSelect?.value || '', 10);

            if (Number.isFinite(lat) && Number.isFinite(lng)) {
                radiusMarker = L.marker([lat, lng], {
                    draggable: true,
                    icon: centerIcon,
                }).addTo(map);

                radiusMarker.bindPopup('Titik Pusat Pencarian Radius (geser untuk memindahkan)');
                radiusMarker.on('dragend', () => {
                    const pos = radiusMarker.getLatLng();
                    latInput.value = pos.lat.toFixed(6);
                    lngInput.value = pos.lng.toFixed(6);
                    updateRadiusVisuals();
                    fetchAndRender();
                });

                if (Number.isFinite(radius) && radius > 0) {
                    radiusCircle = L.circle([lat, lng], {
                        radius,
                        color: '#2563EB',
                        weight: 2,
                        fillColor: '#2563EB',
                        fillOpacity: 0.1,
                    }).addTo(map);

                    if (radiusStatus) {
                        radiusStatus.textContent = `Pusat radius: ${lat.toFixed(5)}, ${lng.toFixed(5)} (${radius} m)`;
                    }
                } else if (radiusStatus) {
                    radiusStatus.textContent = `Pusat siap (${lat.toFixed(5)}, ${lng.toFixed(5)}). Pilih jarak radius untuk memfilter.`;
                }
            } else if (radiusStatus) {
                radiusStatus.textContent = pickingRadiusCenter
                    ? 'Klik sembarang titik pada peta untuk menetapkan pusat radius...'
                    : 'Belum ada titik pusat radius dipilih.';
            }
        };

        const setPickingMode = (enabled) => {
            pickingRadiusCenter = enabled;
            mapEl.style.cursor = enabled ? 'crosshair' : '';
            if (pickCenterBtn) {
                pickCenterBtn.classList.toggle('bg-blue-600', enabled);
                pickCenterBtn.classList.toggle('text-white', enabled);
                pickCenterBtn.classList.toggle('bg-white', !enabled);
                pickCenterBtn.classList.toggle('text-slate-700', !enabled);
            }
            updateRadiusVisuals();
        };

        const renderSideList = (features) => {
            if (!listContainer) {
                return;
            }

            if (features.length === 0) {
                listContainer.innerHTML = '';
                return;
            }

            listContainer.innerHTML = features.slice(0, 12).map((feature) => {
                const p = feature.properties;
                const badgeClass = p.type === 'found'
                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                    : 'bg-red-50 text-red-700 border-red-200';
                const distanceBadge = p.distance_meters !== null && p.distance_meters !== undefined
                    ? `<span class="text-xs font-semibold text-blue-600">~${escapeHtml(p.distance_meters)} m</span>`
                    : '';

                return `
                    <a href="${escapeHtml(p.detail_url)}" class="block rounded-lg border border-slate-200 bg-white p-3 transition hover:border-blue-400">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex rounded-full border px-2 py-0.5 text-[11px] font-semibold ${badgeClass}">
                                ${escapeHtml(p.type_label)}
                            </span>
                            ${distanceBadge}
                        </div>
                        <p class="mt-1.5 line-clamp-1 text-sm font-semibold text-slate-900">${escapeHtml(p.name)}</p>
                        <p class="mt-0.5 text-xs text-slate-500">${escapeHtml(p.location)} &middot; ${escapeHtml(p.event_date_formatted || '')}</p>
                    </a>
                `;
            }).join('');
        };

        const fetchAndRender = async () => {
            if (loadingBanner) {
                loadingBanner.classList.remove('hidden');
            }
            if (errorBanner) {
                errorBanner.classList.add('hidden');
            }
            if (emptyBanner) {
                emptyBanner.classList.add('hidden');
            }

            const params = new URLSearchParams();
            const formData = new FormData(filterForm);
            for (const [key, val] of formData.entries()) {
                const str = String(val).trim();
                if (str !== '') {
                    params.set(key, str);
                }
            }

            if (params.has('radius') && (!params.has('lat') || !params.has('lng'))) {
                const center = map.getCenter();
                latInput.value = center.lat.toFixed(6);
                lngInput.value = center.lng.toFixed(6);
                params.set('lat', latInput.value);
                params.set('lng', lngInput.value);
                updateRadiusVisuals();
            }

            try {
                const url = `${endpoint}${endpoint.includes('?') ? '&' : '?'}${params.toString()}`;
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const geojson = await response.json();
                const features = Array.isArray(geojson.features) ? geojson.features : [];
                lastFeatures = features;

                clusterGroup.clearLayers();

                features.forEach((feature) => {
                    if (!feature?.geometry?.coordinates || feature.geometry.coordinates.length < 2) {
                        return;
                    }

                    const [lng, lat] = feature.geometry.coordinates;
                    const props = feature.properties || {};
                    const marker = L.marker([lat, lng], {
                        icon: props.type === 'found' ? foundIcon : lostIcon,
                    });

                    marker.bindPopup(buildFeaturePopupHtml(props), { maxWidth: 260 });
                    clusterGroup.addLayer(marker);
                });

                syncHeatmap();

                if (countDisplay) {
                    countDisplay.textContent = String(features.length);
                }

                renderSideList(features);

                if (features.length === 0) {
                    if (emptyBanner) {
                        emptyBanner.classList.remove('hidden');
                    }
                    if (radiusCircle) {
                        map.fitBounds(radiusCircle.getBounds(), { padding: [30, 30] });
                    }
                } else if (radiusCircle) {
                    map.fitBounds(radiusCircle.getBounds(), { padding: [30, 30] });
                } else {
                    const bounds = clusterGroup.getBounds();
                    if (bounds.isValid()) {
                        map.fitBounds(bounds, { padding: [40, 40], maxZoom: 17 });
                    }
                }
            } catch (err) {
                if (errorBanner) {
                    errorBanner.classList.remove('hidden');
                }
            } finally {
                if (loadingBanner) {
                    loadingBanner.classList.add('hidden');
                }
            }
        };

        map.on('click', (e) => {
            if (!pickingRadiusCenter || !latInput || !lngInput) {
                return;
            }
            latInput.value = e.latlng.lat.toFixed(6);
            lngInput.value = e.latlng.lng.toFixed(6);
            if (radiusSelect && !radiusSelect.value) {
                radiusSelect.value = '100';
            }
            setPickingMode(false);
            updateRadiusVisuals();
            fetchAndRender();
        });

        if (pickCenterBtn) {
            pickCenterBtn.addEventListener('click', () => {
                setPickingMode(!pickingRadiusCenter);
            });
        }

        if (gpsCenterBtn && latInput && lngInput) {
            gpsCenterBtn.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    if (radiusStatus) {
                        radiusStatus.textContent = 'Browser tidak mendukung Geolocation GPS.';
                    }
                    return;
                }

                const originalLabel = gpsCenterBtn.textContent.trim();
                gpsCenterBtn.disabled = true;
                gpsCenterBtn.textContent = 'Mencari GPS...';

                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        gpsCenterBtn.disabled = false;
                        gpsCenterBtn.textContent = originalLabel;
                        latInput.value = pos.coords.latitude.toFixed(6);
                        lngInput.value = pos.coords.longitude.toFixed(6);
                        if (radiusSelect && !radiusSelect.value) {
                            radiusSelect.value = '100';
                        }
                        setPickingMode(false);
                        updateRadiusVisuals();
                        fetchAndRender();
                    },
                    () => {
                        gpsCenterBtn.disabled = false;
                        gpsCenterBtn.textContent = originalLabel;
                        if (radiusStatus) {
                            radiusStatus.textContent = 'Gagal membaca lokasi GPS. Gunakan "Pilih Titik di Peta" secara manual.';
                        }
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 },
                );
            });
        }

        if (clearRadiusBtn) {
            clearRadiusBtn.addEventListener('click', () => {
                if (latInput) latInput.value = '';
                if (lngInput) lngInput.value = '';
                if (radiusSelect) radiusSelect.value = '';
                setPickingMode(false);
                updateRadiusVisuals();
                fetchAndRender();
            });
        }

        if (radiusSelect) {
            radiusSelect.addEventListener('change', () => {
                updateRadiusVisuals();
                fetchAndRender();
            });
        }

        if (heatmapToggle) {
            heatmapToggle.addEventListener('change', syncHeatmap);
        }

        filterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            fetchAndRender();
        });

        filterForm.addEventListener('reset', () => {
            setTimeout(() => {
                if (latInput) latInput.value = '';
                if (lngInput) lngInput.value = '';
                setPickingMode(false);
                updateRadiusVisuals();
                fetchAndRender();
            }, 20);
        });

        updateRadiusVisuals();
        fetchAndRender();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initPointPickers();
    initReadOnlyMaps();
    initMapExplorers();
});
