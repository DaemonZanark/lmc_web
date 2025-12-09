<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Etatbillet
 * 
 * @property int $idetatbillet
 * @property string $libelleetat
 * 
 * @property Collection|Billet[] $billets
 *
 * @package App\Models
 */
class Etatbillet extends Model
{
	protected $table = 'etatbillet';
	protected $primaryKey = 'idetatbillet';
	public $timestamps = false;

	protected $fillable = [
		'libelleetat'
	];

	public function billets()
	{
		return $this->hasMany(Billet::class, 'idetatbillet');
	}
}
