<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Lieux
 * 
 * @property int $idlieux
 * @property string $nom
 * 
 * @property Collection|Manifestation[] $manifestations
 * @property Collection|SeanceAtelier[] $seance_ateliers
 *
 * @package App\Models
 */
class Lieux extends Model
{
	protected $table = 'lieux';
	protected $primaryKey = 'idlieux';
	public $timestamps = false;

	protected $fillable = [
		'nom'
	];

	public function manifestations()
	{
		return $this->hasMany(Manifestation::class, 'idlieux');
	}

	public function seance_ateliers()
	{
		return $this->hasMany(SeanceAtelier::class, 'idlieux');
	}
}
