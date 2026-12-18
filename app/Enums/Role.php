<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case RedacteurEnChef = 'redacteur_en_chef';
    case Editeur = 'editeur';
    case Journaliste = 'journaliste';
    case Moderateur = 'moderateur';
}