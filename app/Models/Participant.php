<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Participant
 * 
 * @property int $idpersonne
 * @property int $idpays
 * @property string $motdepasse
 * @property Carbon|null $datenaissance
 * @property string|null $adresse
 * 
 * @property Pay $pay
 * @property Personne $personne
 * @property Collection|Avi[] $avis
 * @property Collection|Reservation[] $reservations
 *
 * @package App\Models
 */
class Participant extends Model
{
	protected $table = 'participants';
	protected $primaryKey = 'idpersonne';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idpersonne' => 'int',
		'idpays' => 'int',
		'datenaissance' => 'datetime'
	];

	protected $fillable = [
		'idpays',
		'motdepasse',
		'datenaissance',
		'adresse'
	];

	public function pay()
	{
		return $this->belongsTo(Pay::class, 'idpays');
	}

	public function personne()
	{
		return $this->belongsTo(Personne::class, 'idpersonne');
	}

	public function avis()
	{
		return $this->hasMany(Avi::class, 'idpersonne');
	}

	public function reservations()
	{
		return $this->hasMany(Reservation::class, 'idpersonne');
	}
}
