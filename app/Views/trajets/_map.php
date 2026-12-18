
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<title>Exemple chemin MapLibre</title>
	<link href="https://unpkg.com/maplibre-gl@^6.22.0/dist/maplibre-gl.css" rel="stylesheet">
	<style>
		body { margin: 0; }
		#map { width: 100%; height: 500px; }
	</style>
</head>
<body>
<div id="map"></div>

<script type="module">
import * as maplibregl from 'https://unpkg.com/maplibre-gl@^6.22.0/dist/maplibre-gl.mjs';

	const response = await fetch("get", {
    method: "GET",
    headers: {
        "Accept": "application/json"
    }
});

const result = await response.json();
	
const map = new maplibregl.Map({
	container: 'map',
	style: 'https://api.maptiler.com/maps/streets-v4/style.json?key=mJAX0syoX1Goq4K1kuVN',
	center: [0.1615064820507566, 49.51584055502953],
	zoom: 16
});


map.on('load', () => {

	const chemin = {
		type: 'Feature',
		geometry: {
			type: 'LineString',
			coordinates: result.data
		},
		properties: {}
	};

	// Ajouter la source GeoJSON
	map.addSource('chemin', {
		type: 'geojson',
		data: chemin
	});

	// Dessiner le chemin
	map.addLayer({
		id: 'ligne-chemin',
		type: 'line',
		source: 'chemin',
		layout: {
			'line-join': 'round',
			'line-cap': 'round'
		},
		paint: {
			'line-color': '#1677ff',
			'line-width': 6,
			'line-opacity': 0.9
		}
	});

	// Marqueur de départ
	new maplibregl.Marker({ color: '#16a34a' })
		.setLngLat(chemin.geometry.coordinates[0])
		.setPopup(new maplibregl.Popup().setText('Départ'))
		.addTo(map);

	// Marqueur d'arrivée
	new maplibregl.Marker({ color: '#dc2626' })
		.setLngLat(
			chemin.geometry.coordinates[
				chemin.geometry.coordinates.length - 1
			]
		)
		.setPopup(new maplibregl.Popup().setText('Arrivée'))
		.addTo(map);

	// Adapter le zoom au chemin
	const bounds = new maplibregl.LngLatBounds();

	chemin.geometry.coordinates.forEach(coord => {
		bounds.extend(coord);
	});

	map.fitBounds(bounds, { padding: 60 });
});


</script>
</body>
</html>
