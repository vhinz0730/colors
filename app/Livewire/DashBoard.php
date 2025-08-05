<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Color;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class DashBoard extends Component
{
    use WithFileUploads;

    public $tintColors, $selectedColor;
    public $color_picture, $tint, $hue, $shade, $tone, $base, $color, $gray, $cyan, $magenta, $yellow, $black, $white;
    public $editingTint = false;
    public $editingHue = false;
    public $editingShade = false;
    public $editingTone = false;

    public function mount()
    {
        $this->tintColors = Color::whereNotNull('tint')->orderBy('tint')->get();
    }

    public function editTint($id)
    {
        $this->editingTint = true;
        $this->selectedColor = Color::findOrFail($id);

        $this->tint = $this->selectedColor->tint;
        $this->color = $this->selectedColor->color;
        $this->base = $this->selectedColor->base;
        $this->white = $this->selectedColor->white;
    }
    public function editHue($id)
    {
        $this->editingHue = true;
        $this->selectedColor = Color::findOrFail($id);

        $this->hue = $this->selectedColor->hue;
        $this->cyan = $this->selectedColor->cyan;
        $this->magenta = $this->selectedColor->magenta;
        $this->yellow = $this->selectedColor->yellow;
        $this->black = $this->selectedColor->black;
    }
    public function editShade($id)
    {
        $this->editingShade = true;
        $this->selectedColor = Color::findOrFail($id);

        $this->shade = $this->selectedColor->shade;
        $this->color = $this->selectedColor->color;
        $this->base = $this->selectedColor->base;
        $this->black = $this->selectedColor->black;
    }
    public function editTone($id)
    {
        $this->editingTone = true;
        $this->selectedColor = Color::findOrFail($id);

        $this->tone = $this->selectedColor->tone;
        $this->color = $this->selectedColor->color;
        $this->base = $this->selectedColor->base;
        $this->gray = $this->selectedColor->gray;
    }

    public function updateTint()
    {
        $validatedData = $this->validate([
            'tint' => 'required|string',
            'color' => 'required|string',
            'base' => 'required|numeric',
            'white' => 'nullable|numeric',
            'color_picture' => 'nullable|image|max:2048'
        ]);

        if ($this->color_picture) {
            Storage::delete('public/' . $this->selectedColor->color_photo_path);
            $validatedData['color_photo_path'] = $this->color_picture->store('color_photos', 'public');
        }

        $this->selectedColor->update($validatedData);
        session()->flash('message', 'Color updated successfully!');

        $this->resetForm();
        $this->tintColors = Color::whereNotNull('tint')->orderBy('tint')->get();
    }
    public function updateHue()
    {
        $validatedData = $this->validate([
            'hue' => 'required|string',
            'cyan' => 'required|numeric',
            'magenta' => 'required|numeric',
            'yellow' => 'nullable|numeric',
            'black' => 'nullable|numeric',
            'color_picture' => 'nullable|image|max:2048'
        ]);

        if ($this->color_picture) {
            Storage::delete('public/' . $this->selectedColor->color_photo_path);
            $validatedData['color_photo_path'] = $this->color_picture->store('color_photos', 'public');
        }

        $this->selectedColor->update($validatedData);
        session()->flash('message', 'Color updated successfully!');

        $this->resetForm();
        $this->hueColors = Color::whereNotNull('hue')->orderBy('hue')->get();
    }
    public function updateShade()
    {
        $validatedData = $this->validate([
            'shade' => 'required|string',
            'color' => 'required|string',
            'base' => 'required|numeric',
            'black' => 'nullable|numeric',
            'color_picture' => 'nullable|image|max:2048'
        ]);

        if ($this->color_picture) {
            Storage::delete('public/' . $this->selectedColor->color_photo_path);
            $validatedData['color_photo_path'] = $this->color_picture->store('color_photos', 'public');
        }

        $this->selectedColor->update($validatedData);
        session()->flash('message', 'Color updated successfully!');

        $this->resetForm();
        $this->shadeColors = Color::whereNotNull('shade')->orderBy('shade')->get();
    }
    public function updateTone()
    {
        $validatedData = $this->validate([
            'tone' => 'required|string',
            'color' => 'required|string',
            'base' => 'required|numeric',
            'gray' => 'nullable|numeric',
            'color_picture' => 'nullable|image|max:2048'
        ]);

        if ($this->color_picture) {
            Storage::delete('public/' . $this->selectedColor->color_photo_path);
            $validatedData['color_photo_path'] = $this->color_picture->store('color_photos', 'public');
        }

        $this->selectedColor->update($validatedData);
        session()->flash('message', 'Color updated successfully!');

        $this->resetForm();
        $this->toneColors = Color::whereNotNull('tone')->orderBy('tone')->get();
    }

    public function delete($id)
    {
        $color = Color::findOrFail($id);
        Storage::delete('public/' . $color->color_photo_path);
        $color->delete();

        session()->flash('message', 'Color deleted successfully!');
        $this->tintColors = Color::whereNotNull('tint')->orderBy('tint')->get();
    }

    public function resetForm()
    {
        $this->reset(['tint', 'color', 'base', 'white', 'color_picture', 'editingTint', 'editingHue', 'editingShade', 'editingTone', 'selectedColor']);
    }

    public function render()
    {
        $tintColors = Color::whereNotNull('tint')->orderBy('tint', 'asc')->get();
        $hueColors = Color::whereNotNull('hue')->orderBy('hue', 'asc')->get();
        $shadeColors = Color::whereNotNull('shade')->orderBy('shade', 'asc')->get();
        $toneColors = Color::whereNotNull('tone')->orderBy('tone', 'asc')->get();

        return view('livewire.dash-board', compact('tintColors','hueColors','shadeColors','toneColors'));
    }
}
