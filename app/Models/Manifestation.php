<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Manifestation
 * 
 * @property int $idmanifestation
 * @property int $idlieux
 * @property int $idtheme
 * @property string $nom
 * @property Carbon|null $datedebut
 * @property Carbon|null $datefin
 * @property int $capacitemax
 * @property int|null $placerestante
 * @property string $description
 * @property string|null $resume
 * @property bool|null $payante
 * @property float|null $montant
 * @property string|null $afficheurl
 * 
 * @property Lieux $lieux
 * @property ThemeFestival $theme_festival
 * @property Atelier|null $atelier
 * @property Collection|Avi[] $avis
 * @property Concert|null $concert
 * @property Conference|null $conference
 * @property Exposition|null $exposition
 * @property Collection|PanierManif[] $panier_manifs
 * @property Collection|Reservation[] $reservations
 * @property Collection|Travailler[] $travaillers
 * @property Collection|Viser[] $visers
 *
 * @package App\Models
 */
class Manifestation extends Model
{
	protected $table = 'manifestations';
	protected $primaryKey = 'idmanifestation';
	public $timestamps = false;

	protected $casts = [
		'idlieux' => 'int',
		'idtheme' => 'int',
		'datedebut' => 'datetime',
		'datefin' => 'datetime',
		'capacitemax' => 'int',
		'placerestante' => 'int',
		'payante' => 'bool',
		'montant' => 'float'
	];

	protected $fillable = [
		'idlieux',
		'idtheme',
		'nom',
		'datedebut',
		'datefin',
		'capacitemax',
		'placerestante',
		'description',
		'resume',
		'payante',
		'montant',
		'afficheurl'
	];

	public function lieux()
	{
		return $this->belongsTo(Lieux::class, 'idlieux');
	}

	public function theme_festival()
	{
		return $this->belongsTo(ThemeFestival::class, 'idtheme');
	}

	public function atelier()
	{
		return $this->hasOne(Atelier::class, 'idmanifestation');
	}

	public function avis()
	{
		return $this->hasMany(Avi::class, 'idmanifestation');
	}

	public function concert()
	{
		return $this->hasOne(Concert::class, 'idmanifestation');
	}

	public function conference()
	{
		return $this->hasOne(Conference::class, 'idmanifestation');
	}

	public function exposition()
	{
		return $this->hasOne(Exposition::class, 'idmanifestation');
	}

	public function panier_manifs()
	{
		return $this->hasMany(PanierManif::class, 'idmanifestation');
	}

	public function reservations()
	{
		return $this->hasMany(Reservation::class, 'idmanifestation');
	}

	public function travaillers()
	{
		return $this->hasMany(Travailler::class, 'idmanifestation');
	}

	public function visers()
	{
		return $this->hasMany(Viser::class, 'idmanifestation');
	}
}
