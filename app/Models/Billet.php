<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Billet
 * 
 * @property int $idbillet
 * @property int $idreservation
 * @property int $idetatbillet
 * @property int $idpersonne
 * @property string|null $qrcode
 * @property Carbon|null $datescan
 * 
 * @property Reservation $reservation
 * @property Etatbillet $etatbillet
 * @property Staff $staff
 * @property Personne $personne
 *
 * @package App\Models
 */
class Billet extends Model
{
	protected $table = 'billets';
	protected $primaryKey = 'idbillet';
	public $timestamps = false;

	protected $casts = [
		'idreservation' => 'int',
		'idetatbillet' => 'int',
		'idpersonne' => 'int',
		'datescan' => 'datetime'
	];

	protected $fillable = [
		'idreservation',
		'idetatbillet',
		'idpersonne',
		'qrcode',
		'datescan'
	];

	public function reservation()
	{
		return $this->belongsTo(Reservation::class, 'idreservation');
	}

	public function etatbillet()
	{
		return $this->belongsTo(Etatbillet::class, 'idetatbillet');
	}

	public function staff()
	{
		return $this->belongsTo(Staff::class, 'idpersonne');
	}

	public function personne()
	{
		return $this->belongsTo(Personne::class, 'idpersonne');
	}
}
