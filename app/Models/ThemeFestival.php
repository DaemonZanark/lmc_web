<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ThemeFestival
 * 
 * @property int $idtheme
 * @property string $libelletheme
 * @property int $annee
 * 
 * @property Collection|Manifestation[] $manifestations
 * @property Collection|Sponsoriser[] $sponsorisers
 *
 * @package App\Models
 */
class ThemeFestival extends Model
{
	protected $table = 'theme_festival';
	protected $primaryKey = 'idtheme';
	public $timestamps = false;

	protected $casts = [
		'annee' => 'int'
	];

	protected $fillable = [
		'libelletheme',
		'annee'
	];

	public function manifestations()
	{
		return $this->hasMany(Manifestation::class, 'idtheme');
	}

	public function sponsorisers()
	{
		return $this->hasMany(Sponsoriser::class, 'idtheme');
	}
}
