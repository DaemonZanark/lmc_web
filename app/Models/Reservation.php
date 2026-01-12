<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Reservation
 * 
 * @property int $idreservation
 * @property int $idmoyenpaiement
 * @property int $idmanifestation
 * @property int|null $idcodepromo
 * @property int $iduser
 * @property int $nbplacesreservees
 * @property float|null $montant
 * @property Carbon|null $datereservation
 * @property Carbon|null $datepaiement
 * 
 * @property CodePromo|null $code_promo
 * @property Manifestation $manifestation
 * @property MoyenPaiement $moyen_paiement
 * @property User $user
 * @property Collection|Billet[] $billets
 *
 * @package App\Models
 */
class Reservation extends Model
{
	protected $table = 'reservations';
	protected $primaryKey = 'idreservation';
	public $timestamps = false;

	protected $casts = [
		'idmoyenpaiement' => 'int',
		'idmanifestation' => 'int',
		'idcodepromo' => 'int',
		'iduser' => 'int',
		'nbplacesreservees' => 'int',
		'montant' => 'float',
		'datereservation' => 'datetime',
		'datepaiement' => 'datetime'
	];

	protected $fillable = [
		'idmoyenpaiement',
		'idmanifestation',
		'idcodepromo',
		'iduser',
		'nbplacesreservees',
		'montant',
		'datereservation',
		'datepaiement'
	];

	public function code_promo()
	{
		return $this->belongsTo(CodePromo::class, 'idcodepromo');
	}

	public function manifestation()
	{
		return $this->belongsTo(Manifestation::class, 'idmanifestation');
	}

	public function moyen_paiement()
	{
		return $this->belongsTo(MoyenPaiement::class, 'idmoyenpaiement');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'iduser');
	}

	public function billets()
	{
		return $this->hasMany(Billet::class, 'idreservation');
	}
}
