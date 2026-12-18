<?php

// Textes de la réservation et du paiement : lang('Reservations.cle')
return [
    // Ligne affichée sur la page de paiement Stripe
    'libelle'              => 'Covoiturage {depart} → {arrivee}',

    'reserver'             => 'Réserver et payer',
    'annuler'              => 'Annuler',
    'champPlaces'          => 'Places',

    'reserveeAvecCarte'    => 'Payé avec ta carte enregistrée : ta demande de réservation est envoyée au conducteur.',
    'reservee'             => 'Paiement reçu : ta demande de réservation est envoyée au conducteur.',
    'paiementAnnule'       => "Paiement annulé : aucune réservation n'a été faite.",
    'annulee'              => 'Réservation annulée.',
    'annuleeRemboursee'    => 'Réservation annulée : le remboursement arrive sous quelques jours.',

    'placesInvalides'      => 'Choisis le nombre de places à réserver.',
    'trajetIndisponible'   => "Ce trajet n'est plus réservable.",
    'propreTrajet'         => 'Tu ne peux pas réserver ton propre trajet.',
    'femmesUniquement'     => 'Ce trajet est réservé aux femmes.',
    'dejaReserve'          => 'Tu as déjà une réservation sur ce trajet.',
    'placesInsuffisantes'  => 'Pas assez de places : il en reste {places} sur ce trajet.',
    'paiementIndisponible' => 'Le paiement est indisponible pour le moment, réessaie plus tard.',
    'paiementNonValide'    => "Le paiement n'a pas abouti : aucune réservation n'a été faite.",
    'devenuIndisponible'   => "Le trajet n'est plus réservable : ton paiement a été remboursé.",
    'annulationImpossible' => 'Cette réservation ne peut plus être annulée.',
    'remboursementErreur'  => 'Le remboursement a échoué, réessaie plus tard.',
];
