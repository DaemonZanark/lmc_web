<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Avi
 * 
 * @property int $idavis
 * @property int $idetat
 * @property int $idmanifestation
 * @property int $iduser
 * @property string $note
 * @property string|null $commentaire
 * 
 * @property Participant $participant
 * @property Etatavi $etatavi
 * @property Manifestation $manifestation
 *
 * @package App\Models
 */
class Avi extends Model
{
	protected $table = 'avis';
	protected $primaryKey = 'idavis';
	public $timestamps = false;

	protected $casts = [
		'idetat' => 'int',
		'idmanifestation' => 'int',
		'iduser' => 'int'
	];

	protected $fillable = [
		'idetat',
		'idmanifestation',
		'iduser',
		'note',
		'commentaire'
	];

	public function participant()
	{
		return $this->belongsTo(Participant::class, 'iduser');
	}

	public function etatavi()
	{
		return $this->belongsTo(Etatavi::class, 'idetat');
	}

	public function manifestation()
	{
		return $this->belongsTo(Manifestation::class, 'idmanifestation');
	}
}
