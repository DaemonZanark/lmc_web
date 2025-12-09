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
 * @property int $idpersonne
 * @property int $iddomaine
 * @property string|null $nomdartiste
 * @property string|null $photo
 * 
 * @property DomainesArtistique $domaines_artistique
 * @property Personne $personne
 * @property Collection|Participer[] $participers
 * @property Collection|SeProduire[] $se_produires
 *
 * @package App\Models
 */
class Artiste extends Model
{
	protected $table = 'artistes';
	protected $primaryKey = 'idpersonne';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idpersonne' => 'int',
		'iddomaine' => 'int'
	];

	protected $fillable = [
		'iddomaine',
		'nomdartiste',
		'photo'
	];

	public function domaines_artistique()
	{
		return $this->belongsTo(DomainesArtistique::class, 'iddomaine');
	}

	public function personne()
	{
		return $this->belongsTo(Personne::class, 'idpersonne');
	}

	public function participers()
	{
		return $this->hasMany(Participer::class, 'idpersonne');
	}

	public function se_produires()
	{
		return $this->hasMany(SeProduire::class, 'idpersonne');
	}
}
