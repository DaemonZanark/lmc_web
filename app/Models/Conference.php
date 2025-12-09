<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Conference
 * 
 * @property int $idmanifestation
 * @property string|null $sujet
 * 
 * @property Manifestation $manifestation
 * @property Collection|Intervenir[] $intervenirs
 *
 * @package App\Models
 */
class Conference extends Model
{
	protected $table = 'conferences';
	protected $primaryKey = 'idmanifestation';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idmanifestation' => 'int'
	];

	protected $fillable = [
		'sujet'
	];

	public function manifestation()
	{
		return $this->belongsTo(Manifestation::class, 'idmanifestation');
	}

	public function intervenirs()
	{
		return $this->hasMany(Intervenir::class, 'idmanifestation');
	}
}
