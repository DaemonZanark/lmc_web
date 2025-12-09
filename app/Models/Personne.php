<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Personne
 * 
 * @property int $idpersonne
 * @property string $nom
 * @property string $prenom
 * @property string|null $numtelephone
 * @property string|null $mail
 * 
 * @property Animateur|null $animateur
 * @property Artiste|null $artiste
 * @property Collection|Billet[] $billets
 * @property Intervenant|null $intervenant
 * @property Participant|null $participant
 * @property Staff|null $staff
 *
 * @package App\Models
 */
class Personne extends Model
{
	protected $table = 'personnes';
	protected $primaryKey = 'idpersonne';
	public $timestamps = false;

	protected $fillable = [
		'nom',
		'prenom',
		'numtelephone',
		'mail'
	];

	public function animateur()
	{
		return $this->hasOne(Animateur::class, 'idpersonne');
	}

	public function artiste()
	{
		return $this->hasOne(Artiste::class, 'idpersonne');
	}

	public function billets()
	{
		return $this->hasMany(Billet::class, 'idpersonne');
	}

	public function intervenant()
	{
		return $this->hasOne(Intervenant::class, 'idpersonne');
	}

	public function participant()
	{
		return $this->hasOne(Participant::class, 'idpersonne');
	}

	public function staff()
	{
		return $this->hasOne(Staff::class, 'idpersonne');
	}
}
