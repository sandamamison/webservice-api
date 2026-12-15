<?php

// Partie 2 - Routes API v1
// Note: utilisation de /apiv1/ au lieu de /api/v1/ pour éviter un bug de FlightPHP
// avec les chemins contenant plusieurs segments
Flight::route('GET /apiv1/commandes', [CommandeControllerV1::class, 'lister']);
Flight::route('GET /apiv1/commandes/@id', function ($id) {
    CommandeControllerV1::lire((int)$id);
});

Flight::group('/api/v2', function(){
    
});
