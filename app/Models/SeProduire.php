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
 * @property int $idpersonne
 * 
 * @property Artiste $artiste
 * @property Concert $concert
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
		'idpersonne' => 'int'
	];

	public function artiste()
	{
		return $this->belongsTo(Artiste::class, 'idpersonne');
	}

	public function concert()
	{
		return $this->belongsTo(Concert::class, 'idmanifestation');
	}
}
