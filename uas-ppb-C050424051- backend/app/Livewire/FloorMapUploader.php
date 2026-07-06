<?php

namespace App\Livewire;

use App\Models\Floor;
use App\Services\ChangeLogService;
use Livewire\Component;
use Livewire\WithFileUploads;

class FloorMapUploader extends Component
{
    use WithFileUploads;

    public int $floorId;
    public ?Floor $floor = null;
    public $denahFile = null;
    public bool $uploading = false;

    public function mount(int $floorId): void
    {
        $this->floorId = $floorId;
        $this->floor   = Floor::findOrFail($floorId);
    }

    public function upload(): void
    {
        $this->validate([
            'denahFile' => 'required|file|mimes:svg,png,jpg,jpeg|max:5120',
        ]);

        $this->uploading = true;

        $old = $this->floor->only(['denah_svg', 'denah_image']);

        $ext = $this->denahFile->getClientOriginalExtension();

        if (strtolower($ext) === 'svg') {
            $svg = file_get_contents($this->denahFile->getRealPath());
            $this->floor->update(['denah_svg' => $svg]);
            $new = ['denah_svg' => '(svg content updated)'];
        } else {
            $path = $this->denahFile->store('denah', 'public');
            $this->floor->update(['denah_image' => $path]);
            $new = ['denah_image' => $path];
        }

        app(ChangeLogService::class)->logUbah('floors', $this->floor->id, $old, $new);

        $this->floor     = Floor::find($this->floorId);
        $this->denahFile = null;
        $this->uploading = false;

        $this->dispatch('toast-success', ['message' => 'Denah lantai berhasil diperbarui.']);
    }

    public function render()
    {
        return view('livewire.floor-map-uploader');
    }
}
