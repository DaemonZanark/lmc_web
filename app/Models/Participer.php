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
 * @property int $iduser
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
		'iduser' => 'int'
	];

	public function artiste()
	{
		return $this->belongsTo(Artiste::class, 'iduser');
	}

	public function exposition()
	{
		return $this->belongsTo(Exposition::class, 'idmanifestation');
	}
}
