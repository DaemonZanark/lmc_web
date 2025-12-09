<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Staff
 * 
 * @property int $idpersonne
 * @property int $idrole
 * @property bool|null $estresponsable
 * 
 * @property Personne $personne
 * @property RoleStaff $role_staff
 * @property Collection|Billet[] $billets
 *
 * @package App\Models
 */
class Staff extends Model
{
	protected $table = 'staff';
	protected $primaryKey = 'idpersonne';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idpersonne' => 'int',
		'idrole' => 'int',
		'estresponsable' => 'bool'
	];

	protected $fillable = [
		'idrole',
		'estresponsable'
	];

	public function personne()
	{
		return $this->belongsTo(Personne::class, 'idpersonne');
	}

	public function role_staff()
	{
		return $this->belongsTo(RoleStaff::class, 'idrole');
	}

	public function billets()
	{
		return $this->hasMany(Billet::class, 'idpersonne');
	}
}
