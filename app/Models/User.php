<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

/**
 * Class User
 *
 * @property int $id
 * @property string|null $name
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string|null $phone
 * @property int|null $idpays
 * @property string $zip
 * @property string $password
 * @property string|null $profile_photo
 * @property bool $is_admin
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Pay|null $pay
 * @property Animateur|null $animateur
 * @property Artiste|null $artiste
 * @property Collection|Avi[] $avis
 * @property Collection|DemandesProfile[] $demandes_profiles
 * @property Intervenant|null $intervenant
 * @property Collection|Panier[] $paniers
 * @property Collection|Reservation[] $reservations
 * @property Staff|null $staff
 *
 * @package App\Models
 */
class User extends Authenticatable implements AuthenticatableContract
{
	use Notifiable;
	use HasApiTokens;
	protected $table = 'users';

	protected $casts = [
		'email_verified_at' => 'datetime',
		'idpays' => 'int',
		'is_admin' => 'bool'
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'name',
		'first_name',
		'last_name',
		'email',
		'email_verified_at',
		'phone',
		'idpays',
		'zip',
		'password',
		'profile_photo',
		'is_admin',
		'remember_token'
	];

	public function getUserRole(): string
	{
		if ($this->artiste) {
			return 'Artiste';
		}

		if ($this->animateur) {
			return 'Animateur';
		}

		if ($this->intervenant) {
			return 'Intervenant';
		}

		if ($this->staff) {
			return 'Staff';
		}

		return 'Pas de rôle attribué';
	}

	public function pay()
	{
		return $this->belongsTo(Pay::class, 'idpays');
	}

	public function animateur()
	{
		return $this->hasOne(Animateur::class, 'iduser');
	}

	public function artiste()
	{
		return $this->hasOne(Artiste::class, 'iduser');
	}

	public function avis()
	{
		return $this->hasMany(Avi::class, 'iduser');
	}

	public function demandes_profiles()
	{
		return $this->hasMany(DemandesProfile::class, 'iduser');
	}

	public function intervenant()
	{
		return $this->hasOne(Intervenant::class, 'iduser');
	}

	public function paniers()
	{
		return $this->hasMany(Panier::class, 'iduser');
	}

	public function reservations()
	{
		return $this->hasMany(Reservation::class, 'iduser');
	}

	public function staff()
	{
		return $this->hasOne(Staff::class, 'iduser');
	}
}
