<?php

// Textes de l'inscription : lang('Inscription.cle')
return [
    'nomRequis'              => 'Le nom est obligatoire.',
    'prenomRequis'           => 'Le prénom est obligatoire.',
    'sexeRequis'             => 'Le sexe est obligatoire.',
    'sexeInvalide'           => 'Le sexe est invalide.',
    'emailRequis'            => "L'adresse mail est obligatoire.",
    'emailInvalide'          => "L'adresse mail est invalide.",
    'emailReserve'           => 'Inscription réservée aux adresses @etu.univ-lehavre.fr',
    'emailAutreIdentite'     => "L'adresse ne correspond pas au prénom et au nom saisis.",
    'cguRequises'            => "Tu dois accepter les conditions générales d'utilisation.",
    'confidentialiteRequise' => 'Tu dois accepter la politique de confidentialité.',
    'compteExistant'         => 'Un compte existe déjà avec cette adresse.',

    'codeIncorrect'          => 'Code incorrect ou expiré.',
    'codeEnvoye'             => 'Code envoyé à {adresse}',
    'codeNonEnvoye'          => "Le mail n'a pas pu être envoyé, réessaie.",
    'tropDeCodes'            => 'Trop de codes demandés, réessaie plus tard.',

    'mailObjet'              => 'Ton code de vérification CocoVoit',
    'mailTexte'              => "Ton code de vérification CocoVoit : {code}\n\n"
        . "Il est valable {minutes} minutes.\n"
        . "Si tu n'as pas demandé d'inscription, ignore ce message.\n",
];
