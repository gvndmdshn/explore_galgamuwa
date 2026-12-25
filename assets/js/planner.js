document.addEventListener("DOMContentLoaded", function () {
    // 1. All 10 Destinations Data
    const destinations = [
        { id: 1, name: "Reswehera (Sasseruwa)", lat: 8.0833, lng: 80.2333, cat: "Religious Site", dist: "16 km" },
        { id: 2, name: "Galgamuwa Wewa", lat: 8.1670, lng: 80.2750, cat: "Lakes", dist: "2 km" },
        { id: 3, name: "Yapahuwa Rock Fortress", lat: 7.8167, lng: 80.3107, cat: "Heritage", dist: "16 km" },
        { id: 4, name: "Aukana Buddha Statue", lat: 8.0064, lng: 80.5258, cat: "Religious Site", dist: "14 km" },
        { id: 5, name: "Vijithapura Rajamaha Viharaya", lat: 8.0333, lng: 80.5500, cat: "Heritage", dist: "19 km" },
        { id: 6, name: "Haththikuchi Temple Complex", lat: 8.1200, lng: 80.2500, cat: "Religious Site", dist: "5.1 km" },
        { id: 7, name: "Rajanganaya Dam & Reservoir", lat: 8.1291, lng: 80.2394, cat: "Lakes", dist: "10 km" },
        { id: 8, name: "Palukadawala Wewa", lat: 8.1500, lng: 80.2600, cat: "Lakes", dist: "2 km" },
        { id: 9, name: "Sri Dewagiri Rajamaha Viharaya", lat: 7.9677, lng: 80.2958, cat: "Religious Site", dist: "2.5 km" },
        { id: 10, name: "CEYLON Taste RESTAURANT", lat: 8.1650, lng: 80.2650, cat: "Places to Eat", dist: "5 km" }
    ];

    // 2. Populate Checklist Dynamically
    const checklistContainer = document.getElementById('checklist-container');
    if (checklistContainer) {
        destinations.forEach(place => {
            const label = document.createElement('label');
            label.style.cssText = "display: flex; align-items: center; gap: 10px; font-size: 0.85rem; cursor: pointer; padding: 6px; background: #fdfdfd; border: 1px solid #e1e8ed; border-radius: 4px;";
            
            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'destination';
            checkbox.value = place.id;
            checkbox.style.cursor = 'pointer';

            label.appendChild(checkbox);
            label.appendChild(document.createTextNode(`${place.name} (${place.dist})`));
            checklistContainer.appendChild(label);
        });
    }

    // 3. Initialize Leaflet Map for Itinerary Planner
    const galgamuwaLat = 8.1670;
    const galgamuwaLng = 80.2670;
    
    const map = L.map('map').setView([galgamuwaLat, galgamuwaLng], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png', {
        maxZoom: 20,
        attribution: '&copy; OpenStreetMap France'
    }).addTo(map);

    // Fix for map rendering issues inside hidden containers or flex layouts
    setTimeout(function() {
        map.invalidateSize();
    }, 200);

    let routeLayerGroup = L.layerGroup().addTo(map);

    // 4. Handle "Generate Optimized Route" Click Event
    const planBtn = document.getElementById('plan-route-btn');
    const validationMsg = document.getElementById('validation-msg');
    const routeSteps = document.getElementById('route-steps');

    if (planBtn) {
        planBtn.addEventListener('click', function () {
            const selectedCheckboxes = document.querySelectorAll('input[name="destination"]:checked');

            // Validation: Min 2 places required
            if (selectedCheckboxes.length < 2) {
                if (validationMsg) validationMsg.style.display = 'block';
                return;
            } else {
                if (validationMsg) validationMsg.style.display = 'none';
            }

            // Get selected place objects
            const selectedIds = Array.from(selectedCheckboxes).map(cb => parseInt(cb.value));
            const selectedPlaces = destinations.filter(p => selectedIds.includes(p.id));

            // Clear previous map markers and routes
            routeLayerGroup.clearLayers();

            const latLngs = [];
            if (routeSteps) routeSteps.innerHTML = '';

            // Add markers & build itinerary list
            selectedPlaces.forEach((place, index) => {
                const latLng = [place.lat, place.lng];
                latLngs.push(latLng);

                // Add Marker to Map
                L.marker(latLng).addTo(routeLayerGroup)
                    .bindPopup(`<b>Stop ${index + 1}: ${place.name}</b><br>Category: ${place.cat}`);

                // Append Step to Itinerary Schedule
                if (routeSteps) {
                    const li = document.createElement('li');
                    li.style.marginBottom = "8px";
                    li.innerHTML = `<strong>Stop ${index + 1}: ${place.name}</strong><br><span style="font-size: 0.8rem; color: #666;">Category: ${place.cat} | Distance: ${place.dist} from town</span>`;
                    routeSteps.appendChild(li);
                }
            });

            // Draw Polyline connecting selected destinations
            if (latLngs.length > 1) {
                const polyline = L.polyline(latLngs, { color: '#3498db', weight: 4, opacity: 0.8 });
                routeLayerGroup.addLayer(polyline);
                map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
            }
        });
    }
});