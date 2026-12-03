const destinationCards = document.querySelectorAll('.destination-card');
const map = document.getElementById('map');

destinationCards.forEach(destination => {

    destination.addEventListener('mouseenter', () => {

        const latitude = destination.dataset.lat;
        const longitude = destination.dataset.lon;

        if (latitude === undefined || latitude === '' || longitude === undefined || longitude === '') {
            return;
        }

        const lat = Number(latitude);
        const lon = Number(longitude);

        if (!Number.isFinite(lat) || !Number.isFinite(lon)) {
            return;
        }

        console.log("Destination survolée :", destination);
        console.log("Coordonnées :", lat, lon);

        const delta = 0.15;

        const bbox = [
            lon - delta,
            lat - delta,
            lon + delta,
            lat + delta
        ].join(',');

        const params = new URLSearchParams({
            bbox: bbox,
            layer: 'mapnik',
            marker: `${lat},${lon}`
        });

        map.src = `https://www.openstreetmap.org/export/embed.html?${params}`;

    });

});