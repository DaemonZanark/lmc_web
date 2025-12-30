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
 * @property int $iduser
 * @property int $idpays
 * @property string $motdepasse
 * @property Carbon|null $datenaissance
 * @property string|null $adresse
 * @property string $nom
 * @property string $prenom
 * @property string|null $numtelephone
 * @property string|null $mail
 * 
 * @property Pay $pay
 * @property User $user
 * @property Collection|Avi[] $avis
 * @property Collection|Reservation[] $reservations
 *
 * @package App\Models
 */
class Participant extends Model
{
	protected $table = 'participants';
	protected $primaryKey = 'iduser';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'iduser' => 'int',
		'idpays' => 'int',
		'datenaissance' => 'datetime'
	];

	protected $fillable = [
		'idpays',
		'motdepasse',
		'datenaissance',
		'adresse',
		'nom',
		'prenom',
		'numtelephone',
		'mail'
	];

	public function pay()
	{
		return $this->belongsTo(Pay::class, 'idpays');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'iduser');
	}

	public function avis()
	{
		return $this->hasMany(Avi::class, 'iduser');
	}

	public function reservations()
	{
		return $this->hasMany(Reservation::class, 'iduser');
	}
}
