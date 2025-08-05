<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Color;

class WelcomePage extends Component
{
    public $showTints = false;
    public $showHues = false;
    public $showShades = false;
    public $showTones = false;
    public $selectedColor;

    public function tintDetails($colorId)
    {
        $this->selectedColor = Color::find($colorId);
        $this->showTints = true;
    }
    public function hueDetails($colorId)
    {
        $this->selectedColor = Color::find($colorId);
        $this->showHues = true;
    }
    public function shadeDetails($colorId)
    {
        $this->selectedColor = Color::find($colorId);
        $this->showShades = true;
    }
    public function toneDetails($colorId)
    {
        $this->selectedColor = Color::find($colorId);
        $this->showTones = true;
    }

    public function render()
    {
        $colors = Color::orderBy('color', 'asc')->get();
        $tintColors = Color::whereNotNull('tint')->orderBy('base', 'asc')->get();
        $hueColors = Color::whereNotNull('hue')->orderBy('hue', 'asc')->get();
        $shadeColors = Color::whereNotNull('shade')->orderBy('base', 'asc')->get();
        $toneColors = Color::whereNotNull('tone')->orderBy('base', 'asc')->get();
        $allColors = $colors->merge($tintColors)->merge($hueColors)->merge($shadeColors)->merge($toneColors);
        $uniqueColors = $allColors->unique('color')->values();

        return view('livewire.welcome-page', compact('colors','tintColors','hueColors','shadeColors','toneColors','uniqueColors'));
    }
}
