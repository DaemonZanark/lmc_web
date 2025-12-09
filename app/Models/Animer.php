<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Animer
 * 
 * @property int $idpersonne
 * @property int $idseance
 * 
 * @property Animateur $animateur
 * @property SeanceAtelier $seance_atelier
 *
 * @package App\Models
 */
class Animer extends Model
{
	protected $table = 'animer';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idpersonne' => 'int',
		'idseance' => 'int'
	];

	public function animateur()
	{
		return $this->belongsTo(Animateur::class, 'idpersonne');
	}

	public function seance_atelier()
	{
		return $this->belongsTo(SeanceAtelier::class, 'idseance');
	}
}
