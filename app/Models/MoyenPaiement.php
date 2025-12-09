<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MoyenPaiement
 * 
 * @property int $idmoyenpaiement
 * @property string $libellemoyenpaiement
 * 
 * @property Collection|Reservation[] $reservations
 *
 * @package App\Models
 */
class MoyenPaiement extends Model
{
	protected $table = 'moyen_paiement';
	protected $primaryKey = 'idmoyenpaiement';
	public $timestamps = false;

	protected $fillable = [
		'libellemoyenpaiement'
	];

	public function reservations()
	{
		return $this->hasMany(Reservation::class, 'idmoyenpaiement');
	}
}
