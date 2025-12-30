<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Artiste
 * 
 * @property int $iduser
 * @property int $iddomaine
 * @property string|null $nomdartiste
 * @property string|null $photo
 * @property string $nom
 * @property string $prenom
 * @property string|null $numtelephone
 * @property string|null $mail
 * 
 * @property DomainesArtistique $domaines_artistique
 * @property User $user
 * @property Collection|Participer[] $participers
 * @property Collection|SeProduire[] $se_produires
 *
 * @package App\Models
 */
class Artiste extends Model
{
	protected $table = 'artistes';
	protected $primaryKey = 'iduser';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'iduser' => 'int',
		'iddomaine' => 'int'
	];

	protected $fillable = [
		'iddomaine',
		'nomdartiste',
		'photo',
		'nom',
		'prenom',
		'numtelephone',
		'mail'
	];

	public function domaines_artistique()
	{
		return $this->belongsTo(DomainesArtistique::class, 'iddomaine');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'iduser');
	}

	public function participers()
	{
		return $this->hasMany(Participer::class, 'iduser');
	}

	public function se_produires()
	{
		return $this->hasMany(SeProduire::class, 'iduser');
	}
}
