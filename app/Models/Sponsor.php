<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Sponsor
 * 
 * @property int $idsponsor
 * @property int|null $idrang
 * @property string $nomsponsor
 * @property float|null $montantinvesti
 * 
 * @property RangsSponsor|null $rangs_sponsor
 * @property Collection|CodePromo[] $code_promos
 * @property Collection|Sponsoriser[] $sponsorisers
 *
 * @package App\Models
 */
class Sponsor extends Model
{
	protected $table = 'sponsors';
	protected $primaryKey = 'idsponsor';
	public $timestamps = false;

	protected $casts = [
		'idrang' => 'int',
		'montantinvesti' => 'float'
	];

	protected $fillable = [
		'idrang',
		'nomsponsor',
		'montantinvesti'
	];

	public function rangs_sponsor()
	{
		return $this->belongsTo(RangsSponsor::class, 'idrang');
	}

	public function code_promos()
	{
		return $this->hasMany(CodePromo::class, 'idsponsor');
	}

	public function sponsorisers()
	{
		return $this->hasMany(Sponsoriser::class, 'idsponsor');
	}
}
