<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Conference
 * 
 * @property int $idmanifestation
 * @property string|null $sujet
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
 * @property Collection|Intervenir[] $intervenirs
 *
 * @package App\Models
 */
class Conference extends Model
{
	protected $table = 'conferences';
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
		'sujet',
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

	public function intervenirs()
	{
		return $this->hasMany(Intervenir::class, 'idmanifestation');
	}

	public function intervenants()
	{
		return $this->belongsToMany(
			Intervenant::class,
			'intervenir',
			'idmanifestation',
			'iduser',
			'idmanifestation',
			'iduser'
		);
	}
}
