<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DemandesProfile
 * 
 * @property int $id
 * @property int $iduser
 * @property string $type_profil
 * @property string $motivation
 * @property string|null $experience
 * @property string $statut
 * @property string|null $admin_commentaire
 * @property Carbon|null $date_demande
 * @property Carbon|null $date_traitement
 * 
 * @property User $user
 *
 * @package App\Models
 */
class DemandesProfile extends Model
{
	protected $table = 'demandes_profile';
	public $timestamps = false;

	protected $casts = [
		'iduser' => 'int',
		'date_demande' => 'datetime',
		'date_traitement' => 'datetime'
	];

	protected $fillable = [
		'iduser',
		'type_profil',
		'motivation',
		'experience',
		'statut',
		'admin_commentaire',
		'date_demande',
		'date_traitement'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'iduser');
	}
}
