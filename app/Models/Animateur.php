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
 * @property int $iduser
 * @property string|null $photo
 * @property string|null $description
 * @property string $nom
 * @property string $prenom
 * @property string|null $numtelephone
 * @property string|null $mail
 * 
 * @property User $user
 * @property Collection|Animer[] $animers
 *
 * @package App\Models
 */
class Animateur extends Model
{
	protected $table = 'animateurs';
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

	public function animers()
	{
		return $this->hasMany(Animer::class, 'iduser');
	}
}
