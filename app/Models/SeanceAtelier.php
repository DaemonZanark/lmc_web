<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SeanceAtelier
 * 
 * @property int $idseance
 * @property int $idlieux
 * @property int $idmanifestation
 * @property Carbon|null $dateseance
 * 
 * @property Atelier $atelier
 * @property Lieux $lieux
 * @property Collection|Animer[] $animers
 *
 * @package App\Models
 */
class SeanceAtelier extends Model
{
	protected $table = 'seance_atelier';
	protected $primaryKey = 'idseance';
	public $timestamps = false;

	protected $casts = [
		'idlieux' => 'int',
		'idmanifestation' => 'int',
		'dateseance' => 'datetime'
	];

	protected $fillable = [
		'idlieux',
		'idmanifestation',
		'dateseance'
	];

	public function atelier()
	{
		return $this->belongsTo(Atelier::class, 'idmanifestation');
	}

	public function lieux()
	{
		return $this->belongsTo(Lieux::class, 'idlieux');
	}

	public function animers()
	{
		return $this->hasMany(Animer::class, 'idseance');
	}
}
