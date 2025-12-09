<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Intervenir
 * 
 * @property int $idmanifestation
 * @property int $idpersonne
 * 
 * @property Conference $conference
 * @property Intervenant $intervenant
 *
 * @package App\Models
 */
class Intervenir extends Model
{
	protected $table = 'intervenir';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idmanifestation' => 'int',
		'idpersonne' => 'int'
	];

	public function conference()
	{
		return $this->belongsTo(Conference::class, 'idmanifestation');
	}

	public function intervenant()
	{
		return $this->belongsTo(Intervenant::class, 'idpersonne');
	}
}
