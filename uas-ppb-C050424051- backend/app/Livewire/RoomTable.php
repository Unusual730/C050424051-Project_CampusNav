<?php

namespace App\Livewire;

use App\Models\Building;
use App\Models\Room;
use App\Services\ChangeLogService;
use Livewire\Component;
use Livewire\WithPagination;

class RoomTable extends Component
{
    use WithPagination;

    public string $search   = '';
    public string $gedung   = '';
    public string $lantai   = '';
    public string $tipe     = '';
    public string $status   = '';

    public ?int $confirmDeleteId = null;

    protected $queryString = ['search', 'gedung', 'lantai', 'tipe', 'status'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingGedung(): void { $this->resetPage(); }
    public function updatingLantai(): void  { $this->resetPage(); }
    public function updatingTipe(): void    { $this->resetPage(); }
    public function updatingStatus(): void  { $this->resetPage(); }

    public function confirmDelete(int $id): void
    {
        $this->confirmDeleteId = $id;
    }

    public function cancelDelete(): void
    {
        $this->confirmDeleteId = null;
    }

    public function deleteRoom(): void
    {
        $room = Room::findOrFail($this->confirmDeleteId);
        $old  = $room->toArray();

        $room->facilities()->delete();
        $room->schedules()->delete();
        $room->navigationNode()->delete();
        $room->delete();

        app(ChangeLogService::class)->logHapus('rooms', $old['id'], $old);

        $this->confirmDeleteId = null;
        $this->dispatch('toast-success', ['message' => 'Ruangan berhasil dihapus.']);
    }

    public function updateStatus(int $id, string $status): void
    {
        $room    = Room::findOrFail($id);
        $oldData = $room->only(['status', 'alasan_status']);

        $room->update(['status' => $status, 'alasan_status' => null]);

        app(ChangeLogService::class)->logUbah('rooms', $id, $oldData, $room->only(['status', 'alasan_status']));

        $this->dispatch('toast-success', ['message' => 'Status berhasil diubah.']);
    }

    public function render()
    {
        $query = Room::with(['floor.building'])
            ->when($this->search, fn ($q) =>
                $q->where('kode_ruangan', 'like', "%{$this->search}%")
                  ->orWhere('nama', 'like', "%{$this->search}%"))
            ->when($this->gedung, fn ($q) =>
                $q->whereHas('floor.building', fn ($b) => $b->where('kode', $this->gedung)))
            ->when($this->lantai, fn ($q) =>
                $q->whereHas('floor', fn ($f) => $f->where('nomor_lantai', $this->lantai)))
            ->when($this->tipe,   fn ($q) => $q->where('tipe', $this->tipe))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderBy('kode_ruangan');

        $rooms     = $query->paginate(15);
        $buildings = Building::orderBy('kode')->get();

        return view('livewire.room-table', compact('rooms', 'buildings'));
    }
}
