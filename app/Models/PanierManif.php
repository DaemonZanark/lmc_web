<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PanierManif
 * 
 * @property int $id
 * @property int $idpanier
 * @property int $idmanifestation
 * @property int $nbplaces
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Manifestation $manifestation
 * @property Panier $panier
 *
 * @package App\Models
 */
class PanierManif extends Model
{
	protected $table = 'panier_manifs';

	protected $casts = [
		'idpanier' => 'int',
		'idmanifestation' => 'int',
		'nbplaces' => 'int'
	];

	protected $fillable = [
		'idpanier',
		'idmanifestation',
		'nbplaces'
	];

	public function manifestation()
	{
		return $this->belongsTo(Manifestation::class, 'idmanifestation');
	}

	public function panier()
	{
		return $this->belongsTo(Panier::class, 'idpanier');
	}
}
