<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RoleStaff
 * 
 * @property int $idrole
 * @property string $libellerole
 * 
 * @property Collection|Staff[] $staff
 *
 * @package App\Models
 */
class RoleStaff extends Model
{
	protected $table = 'role_staff';
	protected $primaryKey = 'idrole';
	public $timestamps = false;

	protected $fillable = [
		'libellerole'
	];

	public function staff()
	{
		return $this->hasMany(Staff::class, 'idrole');
	}
}
