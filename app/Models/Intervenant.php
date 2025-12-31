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
 * @property int $iduser
 * @property string|null $photo
 * @property string|null $description
 * @property string $nom
 * @property string $prenom
 * @property string|null $numtelephone
 * @property string|null $mail
 * 
 * @property User $user
 * @property Collection|Intervenir[] $intervenirs
 *
 * @package App\Models
 */
class Intervenant extends Model
{
	protected $table = 'intervenants';
	protected $primaryKey = 'iduser';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'iduser' => 'int'
	];

	protected $fillable = [
		'photo',
		'description',
		'nom',
		'prenom',
		'numtelephone',
		'mail'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'iduser');
	}

	public function intervenirs()
	{
		return $this->hasMany(Intervenir::class, 'iduser');
	}
}
