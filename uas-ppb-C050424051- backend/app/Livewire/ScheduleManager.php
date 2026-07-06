<?php

namespace App\Livewire;

use App\Models\Building;
use App\Models\Room;
use App\Models\Schedule;
use App\Services\ChangeLogService;
use Livewire\Component;
use Livewire\WithPagination;

class ScheduleManager extends Component
{
    use WithPagination;

    public string $search   = '';
    public string $hari     = '';
    public string $gedung   = '';
    public string $tipeFilter = '';
    public ?int   $editId   = null;
    public bool   $showForm = false;
    public ?int   $confirmDeleteId = null;

    // Form fields
    public ?int   $room_id       = null;
    public string $nama_kegiatan = '';
    public string $nama_pengguna = '';
    public string $hari_form     = '';
    public string $tipe          = 'rutin';
    public string $jam_mulai     = '';
    public string $jam_selesai   = '';
    public string $tanggal       = '';

    protected function rules(): array
    {
        return [
            'room_id'       => 'required|exists:rooms,id',
            'nama_kegiatan' => 'required|string|max:200',
            'nama_pengguna' => 'nullable|string|max:150',
            'hari_form'     => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'tipe'          => 'required|in:sekali,rutin',
            'jam_mulai'     => 'required|date_format:H:i',
            'jam_selesai'   => 'required|date_format:H:i|after:jam_mulai',
            'tanggal'       => 'nullable|date|required_if:tipe,sekali',
        ];
    }

    public function updatingSearch(): void    { $this->resetPage(); }
    public function updatingHari(): void      { $this->resetPage(); }
    public function updatingGedung(): void    { $this->resetPage(); }
    public function updatingTipeFilter(): void{ $this->resetPage(); }

    public function openCreate(): void
    {
        $this->reset(['editId', 'room_id', 'nama_kegiatan', 'nama_pengguna', 'hari_form', 'jam_mulai', 'jam_selesai', 'tanggal']);
        $this->tipe     = 'rutin';
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $s = Schedule::findOrFail($id);
        $this->editId        = $id;
        $this->room_id       = $s->room_id;
        $this->nama_kegiatan = $s->nama_kegiatan;
        $this->nama_pengguna = $s->nama_pengguna ?? '';
        $this->hari_form     = $s->hari;
        $this->tipe          = $s->tipe;
        $this->jam_mulai     = substr($s->jam_mulai, 0, 5);
        $this->jam_selesai   = substr($s->jam_selesai, 0, 5);
        $this->tanggal       = $s->tanggal ? $s->tanggal->format('Y-m-d') : '';
        $this->showForm      = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'room_id'       => $this->room_id,
            'nama_kegiatan' => $this->nama_kegiatan,
            'nama_pengguna' => $this->nama_pengguna ?: null,
            'hari'          => $this->hari_form,
            'tipe'          => $this->tipe,
            'jam_mulai'     => $this->jam_mulai,
            'jam_selesai'   => $this->jam_selesai,
            'tanggal'       => $this->tipe === 'sekali' ? ($this->tanggal ?: null) : null,
        ];

        if ($this->editId) {
            $schedule = Schedule::findOrFail($this->editId);
            $old = $schedule->toArray();
            $schedule->update($data);
            app(ChangeLogService::class)->logUbah('schedules', $schedule->id, $old, $schedule->fresh()->toArray());
            $this->dispatch('toast-success', ['message' => 'Jadwal berhasil diperbarui.']);
        } else {
            $schedule = Schedule::create($data);
            app(ChangeLogService::class)->logTambah('schedules', $schedule->toArray());
            $this->dispatch('toast-success', ['message' => 'Jadwal berhasil ditambahkan.']);
        }

        $this->showForm = false;
        $this->reset(['editId', 'room_id', 'nama_kegiatan', 'nama_pengguna', 'hari_form', 'jam_mulai', 'jam_selesai', 'tanggal']);
        $this->tipe = 'rutin';
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmDeleteId = $id;
    }

    public function deleteSchedule(): void
    {
        $schedule = Schedule::findOrFail($this->confirmDeleteId);
        $old = $schedule->toArray();
        $schedule->delete();
        app(ChangeLogService::class)->logHapus('schedules', $old['id'], $old);
        $this->confirmDeleteId = null;
        $this->dispatch('toast-success', ['message' => 'Jadwal berhasil dihapus.']);
    }

    public function render()
    {
        $buildings = Building::orderBy('kode')->get();

        $schedules = Schedule::with(['room.floor.building'])
            ->when($this->search, fn ($q) => $q->where('nama_kegiatan', 'like', "%{$this->search}%")
                ->orWhere('nama_pengguna', 'like', "%{$this->search}%")
                ->orWhereHas('room', fn ($r) => $r->where('kode_ruangan', 'like', "%{$this->search}%")))
            ->when($this->hari,        fn ($q) => $q->where('hari', $this->hari))
            ->when($this->tipeFilter,  fn ($q) => $q->where('tipe', $this->tipeFilter))
            ->when($this->gedung,      fn ($q) => $q->whereHas('room.floor.building', fn ($b) => $b->where('id', $this->gedung)))
            ->orderByRaw("FIELD(hari, 'senin','selasa','rabu','kamis','jumat','sabtu','minggu')")
            ->orderBy('jam_mulai')
            ->paginate(15);

        $rooms = Room::with('floor.building')->orderBy('kode_ruangan')->get();

        return view('livewire.schedule-manager', compact('schedules', 'rooms', 'buildings'));
    }
}
