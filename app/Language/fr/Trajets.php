<?php

// Textes des trajets : lang('Trajets.cle')
return [
    'champDepart'       => 'Départ',
    'champArrivee'      => 'Arrivée',
    'champFrequence'    => 'Fréquence',
    'champDate'         => 'Date',
    'champDates'        => 'Dates du trajet régulier',
    'champHeureDepart'  => 'Heure de départ',
    'champHeureArrivee' => "Heure d'arrivée",
    'champPlaces'       => 'Places proposées',
    'champPrix'         => 'Prix par place',
    'champVehicule'     => 'Véhicule',

    'cree'              => '{nombre, plural, =1{Trajet proposé : il apparaît} other{# trajets proposés : ils apparaissent}} maintenant dans la recherche.',
    'creationErreur'    => "Impossible d'enregistrer le trajet.",
    'adresseInconnue'   => "Adresse introuvable : « {adresse} ». Précise la ville ou la rue.",
    'geocodageErreur'   => "Le service d'adresses ne répond pas, réessaie dans un instant.",
    'vehiculeInconnu'   => 'Choisis un de tes véhicules.',
    'tropDePlaces'      => 'Ce véhicule a {max} places passagers au maximum.',
    'datePassee'        => 'Le départ doit être dans le futur.',
    'tropDeDates'       => 'Choisis {max} dates au maximum.',
    'arriveeAvantDepart' => "L'arrivée doit être après le départ.",

    // Rôle de l'utilisateur ou état de sa réservation, affiché sur la carte d'un trajet
    'conducteur'        => 'Conducteur',
    'reservation'       => [
        'en_attente' => 'Réservation en attente',
        'acceptee'   => 'Réservation acceptée',
        'refusee'    => 'Réservation refusée',
        'annulee'    => 'Réservation annulée',
    ],
    'statut'            => [
        'a_venir' => 'À venir',
        'termine' => 'Terminé',
        'annule'  => 'Annulé',
    ],
];
