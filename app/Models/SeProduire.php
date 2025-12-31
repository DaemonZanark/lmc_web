<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SeProduire
 * 
 * @property int $idmanifestation
 * @property int $iduser
 * 
 * @property Concert $concert
 * @property Artiste $artiste
 *
 * @package App\Models
 */
class SeProduire extends Model
{
	protected $table = 'se_produire';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idmanifestation' => 'int',
		'iduser' => 'int'
	];

	public function concert()
	{
		return $this->belongsTo(Concert::class, 'idmanifestation');
	}

	public function artiste()
	{
		return $this->belongsTo(Artiste::class, 'iduser');
	}
}
