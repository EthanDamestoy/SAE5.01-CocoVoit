<?php

// Messages par défaut des règles de validation ; les règles absentes d'ici restent en anglais
return [
    'required'           => 'Le champ « {field} » est obligatoire.',
    'min_length'         => 'Le champ « {field} » doit faire au moins {param} caractères.',
    'max_length'         => 'Le champ « {field} » ne doit pas dépasser {param} caractères.',
    'in_list'            => 'La valeur du champ « {field} » est invalide.',
    'matches'            => 'Les champs « {field} » et « {param} » sont différents.',
    'regex_match'        => "Le champ « {field} » n'est pas au bon format.",
    'valid_email'        => 'Le champ « {field} » doit contenir une adresse mail valide.',
    'is_natural_no_zero' => 'Le champ « {field} » doit être un nombre supérieur à zéro.',
    'less_than_equal_to' => 'Le champ « {field} » ne doit pas dépasser {param}.',

    'marque_connue'      => 'Cette marque est inconnue : choisissez-la dans la liste.',
    'modele_connu'       => 'Ce modèle est inconnu pour cette marque : choisissez-le dans la liste, ou « Autre ».',

    'is_image'           => "Le fichier « {field} » n'est pas une image valide.",
    'mime_in'            => "Le format du fichier « {field} » n'est pas accepté.",
    'max_size'           => 'Le fichier « {field} » est trop lourd.',
];
