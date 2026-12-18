<?php
// Icône de voiture de la couleur du véhicule (gris si couleur hors liste)
use App\Models\VehiculeModel;

$code = VehiculeModel::COULEURS[$vehicule['couleur'] ?? ''] ?? '#6c757d';
?>
<i class="bi bi-car-front-fill fs-5" style="color: <?= $code ?>; text-shadow: 0 0 1px #495057" aria-hidden="true"></i>
