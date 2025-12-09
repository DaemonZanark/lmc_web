<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DomainesArtistique
 * 
 * @property int $iddomaine
 * @property string $libelledomaine
 * 
 * @property Collection|Artiste[] $artistes
 *
 * @package App\Models
 */
class DomainesArtistique extends Model
{
	protected $table = 'domaines_artistiques';
	protected $primaryKey = 'iddomaine';
	public $timestamps = false;

	protected $fillable = [
		'libelledomaine'
	];

	public function artistes()
	{
		return $this->hasMany(Artiste::class, 'iddomaine');
	}
}
