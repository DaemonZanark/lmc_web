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
 * @property string|null $qrcode
 * @property Carbon|null $datescann
 * 
 * @property Etatbillet $etatbillet
 * @property Reservation $reservation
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
		'datescann' => 'datetime'
	];

	protected $fillable = [
		'idreservation',
		'idetatbillet',
		'qrcode',
		'datescann'
	];

	public function etatbillet()
	{
		return $this->belongsTo(Etatbillet::class, 'idetatbillet');
	}

	public function reservation()
	{
		return $this->belongsTo(Reservation::class, 'idreservation');
	}
}
