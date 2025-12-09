<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Viser
 * 
 * @property int $idmanifestation
 * @property int $idtype
 * 
 * @property Manifestation $manifestation
 * @property TypePublic $type_public
 *
 * @package App\Models
 */
class Viser extends Model
{
	protected $table = 'viser';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idmanifestation' => 'int',
		'idtype' => 'int'
	];

	public function manifestation()
	{
		return $this->belongsTo(Manifestation::class, 'idmanifestation');
	}

	public function type_public()
	{
		return $this->belongsTo(TypePublic::class, 'idtype');
	}
}
