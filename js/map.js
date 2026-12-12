// Χάρτης με Leaflet
document.addEventListener('DOMContentLoaded', function () {
    var map = L.map('map').setView([37.9838, 23.7275], 15); // Αθήνα
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    L.marker([37.9838, 23.7275]).addTo(map)
        .bindPopup('Municipal Library')
        .openPopup();
});
