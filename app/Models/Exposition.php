<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Exposition
 * 
 * @property int $idmanifestation
 * @property string|null $description
 * 
 * @property Manifestation $manifestation
 * @property Collection|Participer[] $participers
 *
 * @package App\Models
 */
class Exposition extends Model
{
	protected $table = 'expositions';
	protected $primaryKey = 'idmanifestation';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idmanifestation' => 'int'
	];

	protected $fillable = [
		'description'
	];

	public function manifestation()
	{
		return $this->belongsTo(Manifestation::class, 'idmanifestation');
	}

	public function participers()
	{
		return $this->hasMany(Participer::class, 'idmanifestation');
	}
}
