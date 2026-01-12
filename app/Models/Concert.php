<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Concert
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
 * @property int $duree
 * 
 * @property Manifestation $manifestation
 * @property Collection|SeProduire[] $se_produires
 *
 * @package App\Models
 */
class Concert extends Model
{
	protected $table = 'concerts';
	protected $primaryKey = 'idmanifestation';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idmanifestation' => 'int',
		'duree' => 'int',
		'datedebut' => 'datetime',
		'payante' => 'bool',
		'placerestante' => 'int',
		'datefin' => 'datetime'
	];

	protected $fillable = [
		'duree',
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

	public function se_produires()
	{
		return $this->hasMany(SeProduire::class, 'idmanifestation');
	}

	public function artistes()
	{
		return $this->belongsToMany(
			Artiste::class,
			'se_produire',
			'idmanifestation',
			'iduser',
			'idmanifestation',
			'iduser'
		)->select('artistes.*');
	}
	
}
