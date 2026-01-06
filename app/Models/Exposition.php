<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Exposition
 * 
 * @property int $idmanifestation
 * @property string $nom
 * @property Carbon|null $datedebut
 * @property string $capacitemax
 * @property string $description
 * @property bool|null $payante
 * @property string|null $afficheurl
 * @property string|null $resume
 * @property int|null $placerestante
 * @property Carbon|null $datefin
 * 
 * @property Manifestation $manifestation
 * @property Collection|Participer[] $participers
 *
 * @package App\Models
 */
class Exposition extends Model
{
	protected $table = 'expositions';
	protected $primaryKey = 'idmanifestation';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idmanifestation' => 'int',
		'datedebut' => 'datetime',
		'payante' => 'bool',
		'placerestante' => 'int',
		'datefin' => 'datetime'
	];

	protected $fillable = [
		'nom',
		'datedebut',
		'capacitemax',
		'description',
		'payante',
		'afficheurl',
		'resume',
		'placerestante',
		'datefin'
	];

	public function manifestation()
	{
		return $this->belongsTo(Manifestation::class, 'idmanifestation');
	}

	public function participers()
	{
		return $this->hasMany(Participer::class, 'idmanifestation');
	}
	public function artistes()
	{
		return $this->belongsToMany(
			Artiste::class,
			'participer',        // Table pivot
			'idmanifestation',   // Foreign key de Exposition dans participer
			'iduser',            // Foreign key de Artiste dans participer
			'idmanifestation',   // Local key de Exposition
			'iduser'             // Local key de Artiste (clé primaire)
		)->select('artistes.*');  // ✅ Sélectionner uniquement les colonnes d'artistes
	}
	
}
