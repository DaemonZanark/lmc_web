<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Sponsoriser
 * 
 * @property int $idsponsor
 * @property int $idtheme
 * 
 * @property Sponsor $sponsor
 * @property ThemeFestival $theme_festival
 *
 * @package App\Models
 */
class Sponsoriser extends Model
{
	protected $table = 'sponsoriser';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idsponsor' => 'int',
		'idtheme' => 'int'
	];

	public function sponsor()
	{
		return $this->belongsTo(Sponsor::class, 'idsponsor');
	}

	public function theme_festival()
	{
		return $this->belongsTo(ThemeFestival::class, 'idtheme');
	}
}
