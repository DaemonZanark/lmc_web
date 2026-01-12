<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RangsSponsor
 * 
 * @property int $idrang
 * @property string $libellerang
 * @property int $quotaplaces
 * 
 * @property Collection|Sponsor[] $sponsors
 *
 * @package App\Models
 */
class RangsSponsor extends Model
{
	protected $table = 'rangs_sponsors';
	protected $primaryKey = 'idrang';
	public $timestamps = false;

	protected $casts = [
		'quotaplaces' => 'int'
	];

	protected $fillable = [
		'libellerang',
		'quotaplaces'
	];

	public function sponsors()
	{
		return $this->hasMany(Sponsor::class, 'idrang');
	}
}
