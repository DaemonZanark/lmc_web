<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Pay
 * 
 * @property int $idpays
 * @property string $nompays
 * 
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Pay extends Model
{
	protected $table = 'pays';
	protected $primaryKey = 'idpays';
	public $timestamps = false;

	protected $fillable = [
		'nompays'
	];

	public function getCodeAttribute()
    {
        $mapping = [
            // Europe
            'France' => 'fr',
            'Belgique' => 'be',
            'Suisse' => 'ch',
            'Luxembourg' => 'lu',
            'Allemagne' => 'de',
            'Espagne' => 'es',
            'Italie' => 'it',
            'Royaume-Uni' => 'gb',
            'Portugal' => 'pt',
            'Pays-Bas' => 'nl',
            'Autriche' => 'at',
            'Grèce' => 'gr',
            'Irlande' => 'ie',
            'Pologne' => 'pl',
            'Suède' => 'se',
            'Norvège' => 'no',
            'Danemark' => 'dk',
            'Finlande' => 'fi',
            
            // Amériques
            'Canada' => 'ca',
            'États-Unis' => 'us',
            'Mexique' => 'mx',
            'Brésil' => 'br',
            'Argentine' => 'ar',
            
            // Afrique
            'Maroc' => 'ma',
            'Algérie' => 'dz',
            'Tunisie' => 'tn',
            'Sénégal' => 'sn',
            'Côte d\'Ivoire' => 'ci',
            
            // Asie
            'Japon' => 'jp',
            'Chine' => 'cn',
            'Inde' => 'in',
            'Corée du Sud' => 'kr',
        ];



        return $mapping[$this->nompays] ?? 'un';
    }


	public function users()
	{
		return $this->hasMany(User::class, 'idpays');
	}
}
