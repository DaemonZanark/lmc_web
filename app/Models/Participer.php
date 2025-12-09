<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Participer
 * 
 * @property int $idmanifestation
 * @property int $idpersonne
 * 
 * @property Artiste $artiste
 * @property Exposition $exposition
 *
 * @package App\Models
 */
class Participer extends Model
{
	protected $table = 'participer';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idmanifestation' => 'int',
		'idpersonne' => 'int'
	];

	public function artiste()
	{
		return $this->belongsTo(Artiste::class, 'idpersonne');
	}

	public function exposition()
	{
		return $this->belongsTo(Exposition::class, 'idmanifestation');
	}
}
