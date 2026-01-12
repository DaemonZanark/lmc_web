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
 * @property int $iduser
 * @property int $idrole
 * @property bool|null $estresponsable
 * @property string $nom
 * @property string $prenom
 * @property string|null $numtelephone
 * @property string|null $mail
 * 
 * @property RoleStaff $role_staff
 * @property User $user
 * @property Collection|Travailler[] $travaillers
 *
 * @package App\Models
 */
class Staff extends Model
{
	protected $table = 'staff';
	protected $primaryKey = 'iduser';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'iduser' => 'int',
		'idrole' => 'int',
		'estresponsable' => 'bool'
	];

	protected $fillable = [
		'idrole',
		'estresponsable',
		'nom',
		'prenom',
		'numtelephone',
		'mail'
	];

	public function role_staff()
	{
		return $this->belongsTo(RoleStaff::class, 'idrole');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'iduser');
	}

	public function travaillers()
	{
		return $this->hasMany(Travailler::class, 'iduser');
	}
}
