<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CodePromo
 * 
 * @property int $idcodepromo
 * @property int $idsponsor
 * @property int|null $nbplacerestante
 * @property string $codepromo
 * 
 * @property Sponsor $sponsor
 * @property Collection|Panier[] $paniers
 * @property Collection|Reservation[] $reservations
 *
 * @package App\Models
 */
class CodePromo extends Model
{
	protected $table = 'code_promo';
	protected $primaryKey = 'idcodepromo';
	public $timestamps = false;

	protected $casts = [
		'idsponsor' => 'int',
		'nbplacerestante' => 'int'
	];

	protected $fillable = [
		'idsponsor',
		'nbplacerestante',
		'codepromo'
	];

	public function sponsor()
	{
		return $this->belongsTo(Sponsor::class, 'idsponsor');
	}

	public function paniers()
	{
		return $this->hasMany(Panier::class, 'idcodepromo');
	}

	public function reservations()
	{
		return $this->hasMany(Reservation::class, 'idcodepromo');
	}
}
