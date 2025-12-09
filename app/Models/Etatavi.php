<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Etatavi
 * 
 * @property int $idetat
 * @property string $libelleetat
 * 
 * @property Collection|Avi[] $avis
 *
 * @package App\Models
 */
class Etatavi extends Model
{
	protected $table = 'etatavis';
	protected $primaryKey = 'idetat';
	public $timestamps = false;

	protected $fillable = [
		'libelleetat'
	];

	public function avis()
	{
		return $this->hasMany(Avi::class, 'idetat');
	}
}
