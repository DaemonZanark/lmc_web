<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TypePublic
 * 
 * @property int $idtype
 * @property string $libelletype
 * 
 * @property Collection|Viser[] $visers
 *
 * @package App\Models
 */
class TypePublic extends Model
{
	protected $table = 'type_public';
	protected $primaryKey = 'idtype';
	public $timestamps = false;

	protected $fillable = [
		'libelletype'
	];

	public function visers()
	{
		return $this->hasMany(Viser::class, 'idtype');
	}
}
