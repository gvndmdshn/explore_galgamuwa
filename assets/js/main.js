document.addEventListener("DOMContentLoaded", function () {
    // 1. Initialize Leaflet Overview Map
    const mapContainer = document.getElementById('overview-map');
    if (mapContainer) {
        // Galgamuwa Town Center Coordinates
        const galgamuwaLat = 8.1670;
        const galgamuwaLng = 80.2670;

        const map = L.map('overview-map').setView([galgamuwaLat, galgamuwaLng], 11);

        // OpenStreetMap Tile Layer
        L.tileLayer('https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png', {
            maxZoom: 20,
            attribution: '&copy; OpenStreetMap France | &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Galgamuwa Town Center Marker
        L.marker([galgamuwaLat, galgamuwaLng]).addTo(map)
            .bindPopup("<b>Galgamuwa Town Center</b><br>Central Hub (25 km Radius)").openPopup();

        // Use destinations data passed from PHP (dbDestinations)
        if (typeof dbDestinations !== 'undefined' && Array.isArray(dbDestinations)) {
            dbDestinations.forEach(place => {
                L.marker([parseFloat(place.latitude), parseFloat(place.longitude)]).addTo(map)
                    .bindPopup(`<b>${place.name}</b><br>Category: ${place.category}<br>Distance: ${place.distance} from Town`);
            });
        }
    }

    // 2. Filter Functionality (Search, Category, and Distance Radius)
    const searchInput = document.getElementById('search-input');
    const categoryFilter = document.getElementById('category-filter');
    const distanceSlider = document.getElementById('distance-slider');
    const distanceValue = document.getElementById('distance-value');
    const resetBtn = document.getElementById('reset-all-btn');
    const cards = document.querySelectorAll('.destination-card');

    function filterCards() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const selectedCategory = categoryFilter ? categoryFilter.value : '';
        const maxDistance = distanceSlider ? parseFloat(distanceSlider.value) : 25;

        if (distanceValue) {
            distanceValue.textContent = maxDistance + ' km';
        }

        cards.forEach(card => {
            const title = card.querySelector('h4').textContent.toLowerCase();
            const category = card.getAttribute('data-category');
            const distance = parseFloat(card.getAttribute('data-distance'));

            const matchesSearch = title.includes(query);
            const matchesCategory = selectedCategory === '' || category === selectedCategory;
            const matchesDistance = distance <= maxDistance;

            if (matchesSearch && matchesCategory && matchesDistance) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterCards);
    if (categoryFilter) categoryFilter.addEventListener('change', filterCards);
    if (distanceSlider) distanceSlider.addEventListener('input', filterCards);

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (categoryFilter) categoryFilter.value = '';
            if (distanceSlider) distanceSlider.value = 25;
            if (distanceValue) distanceValue.textContent = '25 km';
            cards.forEach(card => card.style.display = 'block');
        });
    }
});