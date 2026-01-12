<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Travailler
 * 
 * @property int $iduser
 * @property int $idmanifestation
 * 
 * @property Manifestation $manifestation
 * @property Staff $staff
 *
 * @package App\Models
 */
class Travailler extends Model
{
	protected $table = 'travailler';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'iduser' => 'int',
		'idmanifestation' => 'int'
	];

	public function manifestation()
	{
		return $this->belongsTo(Manifestation::class, 'idmanifestation');
	}

	public function staff()
	{
		return $this->belongsTo(Staff::class, 'iduser');
	}
}
