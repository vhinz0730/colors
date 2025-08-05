<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Color;
use Illuminate\Support\Facades\Storage;

class AddColor extends Component
{
    use WithFileUploads;

    public $color_picture;
    public $tint, $hue, $shade, $tone;
    public $base, $color, $gray, $cyan, $magenta, $yellow, $black, $white;
    public $success = false;

    public function create()
    {
        $validatedData = $this->validate([
            'color_picture' => 'image|max:2048',
            'base' => 'nullable|string',
            'color' => 'nullable|string',
            'tint' => 'nullable|string',
            'hue' => 'nullable|string',
            'shade' => 'nullable|string',
            'tone' => 'nullable|string',
            'gray' => 'nullable|string',
            'cyan' => 'nullable|string',
            'magenta' => 'nullable|string',
            'yellow' => 'nullable|string',
            'black' => 'nullable|string',
            'white' => 'nullable|string',
        ]);

        foreach ($validatedData as $key => $value) {
            if (is_string($value)) {
                $validatedData[$key] = ucwords($value);
            }
        }
    
        if ($this->color_picture) {
            $validatedData['color_photo_path'] = $this->color_picture->store('color_photos', 'public');
        }

        Color::create($validatedData);

        $this->success = true;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['color_picture', 'tint', 'color', 'hue', 'shade', 'tone', 'base', 'gray', 'cyan', 'magenta', 'yellow', 'black', 'white']);
    }

    public function render()
    {
        return view('livewire.add-color');
    }
}
