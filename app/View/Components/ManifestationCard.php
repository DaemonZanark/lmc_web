<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Manifestation;
use PharIo\Manifest\Manifest;

class ManifestationCard extends Component
{
    /**
     * Create a new component instance.
     */
    public Manifestation $manifestation;
    public string $type;
    public string $color;

    public function __construct(Manifestation $manifestation)
    {
        //
        $this->manifestation = $manifestation;
        
        // Déterminer le type et la couleur automatiquement
        if ($manifestation->concert) {
            $this->type = 'Concert';
            $this->color = 'bg-[#E43F6F]';
        } elseif ($manifestation->atelier) {
            $this->type = 'Atelier';
            $this->color = 'bg-[#F56476]';
        } elseif ($manifestation->conference) {
            $this->type = 'Conférence';
            $this->color = 'bg-[#008DD5]';
        } elseif ($manifestation->exposition) {
            $this->type = 'Exposition';
            $this->color = 'bg-[#EBCBC2]';
        } else {
            $this->type = 'Événement';
            $this->color = 'bg-gray-500';
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.manifestation-card');
    }
}
