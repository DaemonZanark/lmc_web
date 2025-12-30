<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
/**
 * Class User
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string|null $phone
 * @property string $country
 * @property string $zip
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Animateur|null $animateur
 * @property Artiste|null $artiste
 * @property Intervenant|null $intervenant
 * @property Participant|null $participant
 * @property Staff|null $staff
 *
 * @package App\Models
 */
class User extends Authenticatable implements AuthenticatableContract
{
	use Notifiable;
	protected $table = 'users';

	protected $casts = [
		'email_verified_at' => 'datetime'
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'name',
		'email',
		'email_verified_at',
		'phone',
		'country',
		'zip',
		'password',
		'remember_token'
	];

	public function animateur()
	{
		return $this->hasOne(Animateur::class, 'iduser');
	}

	public function artiste()
	{
		return $this->hasOne(Artiste::class, 'iduser');
	}

	public function intervenant()
	{
		return $this->hasOne(Intervenant::class, 'iduser');
	}

	public function participant()
	{
		return $this->hasOne(Participant::class, 'iduser');
	}

	public function staff()
	{
		return $this->hasOne(Staff::class, 'iduser');
	}
}
