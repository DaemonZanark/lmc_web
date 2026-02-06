<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Panier
 *
 * @property int $idpanier
 * @property int $iduser
 * @property int|null $idcodepromo
 * @property float|null $montanttotal
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property CodePromo|null $code_promo
 * @property User $user
 * @property Collection|PanierManif[] $panier_manifs
 *
 * @package App\Models
 */
class Panier extends Model
{
	protected $table = 'paniers';
	protected $primaryKey = 'idpanier';

	protected $casts = [
		'iduser' => 'int',
		'idcodepromo' => 'int',
		'montanttotal' => 'float'
	];

	protected $fillable = [
		'iduser',
		'idcodepromo',
		'montanttotal'
	];

    public function manifestations()
    {
        return $this->belongsToMany(
            Manifestation::class,
            'panier_manifs',          // table pivot
            'idpanier',               // clé étrangère vers paniers
            'idmanifestation'         // clé étrangère vers manifestations
        )->withPivot('nbplaces')
            ->withTimestamps();
    }

	public function code_promo()
	{
		return $this->belongsTo(CodePromo::class, 'idcodepromo');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'iduser');
	}

	public function panier_manifs()
	{
		return $this->hasMany(PanierManif::class, 'idpanier');
	}
}
