<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Atelier
 * 
 * @property int $idmanifestation
 * @property string $nom
 * @property Carbon|null $datedebut
 * @property string $capacitemax
 * @property string $description
 * @property bool|null $payante
 * @property string|null $afficheurl
 * @property string|null $resume
 * @property int|null $placerestante
 * @property Carbon|null $datefin
 * 
 * @property Manifestation $manifestation
 * @property Collection|SeanceAtelier[] $seance_ateliers
 *
 * @package App\Models
 */
class Atelier extends Model
{
	protected $table = 'ateliers';
	protected $primaryKey = 'idmanifestation';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idmanifestation' => 'int',
		'datedebut' => 'datetime',
		'payante' => 'bool',
		'placerestante' => 'int',
		'datefin' => 'datetime'
	];

	protected $fillable = [
		'nom',
		'datedebut',
		'capacitemax',
		'description',
		'payante',
		'afficheurl',
		'resume',
		'placerestante',
		'datefin'
	];

	public function manifestation()
	{
		return $this->belongsTo(Manifestation::class, 'idmanifestation');
	}

	public function seance_ateliers()
	{
		return $this->hasMany(SeanceAtelier::class, 'idmanifestation');
	}

	public function animateurs()
    {
        return $this->hasManyThrough(
            Animateur::class,
            SeanceAtelier::class,
            'idmanifestation',  // Clé étrangère sur seance_atelier
            'iduser',           // Clé étrangère sur animateurs
            'idmanifestation',  // Clé locale sur ateliers
            'idseance'          // Clé locale sur seance_atelier
        )
        ->join('animer', 'seance_atelier.idseance', '=', 'animer.idseance')
        ->select('animateurs.*')
        ->distinct();
    }
}
