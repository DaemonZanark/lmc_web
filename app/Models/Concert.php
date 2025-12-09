<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Concert
 * 
 * @property int $idmanifestation
 * @property string $duree
 * 
 * @property Manifestation $manifestation
 * @property Collection|SeProduire[] $se_produires
 *
 * @package App\Models
 */
class Concert extends Model
{
	protected $table = 'concerts';
	protected $primaryKey = 'idmanifestation';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idmanifestation' => 'int'
	];

	protected $fillable = [
		'duree'
	];

	public function manifestation()
	{
		return $this->belongsTo(Manifestation::class, 'idmanifestation');
	}

	public function se_produires()
	{
		return $this->hasMany(SeProduire::class, 'idmanifestation');
	}
}
