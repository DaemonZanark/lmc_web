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
 * @property int $iduser
 * @property string|null $qrcode
 * @property Carbon|null $datescann
 * 
 * @property Reservation $reservation
 * @property Etatbillet $etatbillet
 * @property Staff $staff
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
		'iduser' => 'int',
		'datescann' => 'datetime'
	];

	protected $fillable = [
		'idreservation',
		'idetatbillet',
		'iduser',
		'qrcode',
		'datescann'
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
		return $this->belongsTo(Staff::class, 'iduser');
	}
}
