<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Pay
 * 
 * @property int $idpays
 * @property string $nompays
 * 
 * @property Collection|Participant[] $participants
 *
 * @package App\Models
 */
class Pay extends Model
{
	protected $table = 'pays';
	protected $primaryKey = 'idpays';
	public $timestamps = false;

	protected $fillable = [
		'nompays'
	];

	public function participants()
	{
		return $this->hasMany(Participant::class, 'idpays');
	}
}
