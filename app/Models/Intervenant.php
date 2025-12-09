<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Intervenant
 * 
 * @property int $idpersonne
 * @property string|null $photo
 * @property string|null $description
 * 
 * @property Personne $personne
 * @property Collection|Intervenir[] $intervenirs
 *
 * @package App\Models
 */
class Intervenant extends Model
{
	protected $table = 'intervenants';
	protected $primaryKey = 'idpersonne';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idpersonne' => 'int'
	];

	protected $fillable = [
		'photo',
		'description'
	];

	public function personne()
	{
		return $this->belongsTo(Personne::class, 'idpersonne');
	}

	public function intervenirs()
	{
		return $this->hasMany(Intervenir::class, 'idpersonne');
	}
}
