<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Animateur
 * 
 * @property int $idpersonne
 * @property string|null $photo
 * @property string|null $description
 * 
 * @property Personne $personne
 * @property Collection|Animer[] $animers
 *
 * @package App\Models
 */
class Animateur extends Model
{
	protected $table = 'animateurs';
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

	public function animers()
	{
		return $this->hasMany(Animer::class, 'idpersonne');
	}
}
