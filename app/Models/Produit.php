<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produits';

    protected $fillable = [
        'nom',
        'prix',
        'quantite'
    ];
}
Produit::create(['nom' => 'Clavier', 'prix' => 150, 'quantite' => 10]);
Produit::create(['nom' => 'Souris', 'prix' => 80, 'quantite' => 25]);
Produit::create(['nom' => 'Ecran', 'prix' => 1200, 'quantite' => 5]);