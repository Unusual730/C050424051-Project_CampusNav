<?php

namespace App\Livewire;

use App\Models\Building;
use App\Models\Facility;
use App\Models\Floor;
use App\Models\Room;
use App\Services\ChangeLogService;
use Livewire\Component;

class RoomForm extends Component
{
    public ?int  $roomId     = null;
    public int   $floor_id   = 0;
    public int   $building_id= 0;
    public string $kode_ruangan = '';
    public string $nama         = '';
    public string $tipe         = 'kelas';
    public int   $kapasitas    = 0;
    public string $status       = 'tersedia';
    public string $alasan_status= '';
    public string $posisi_x     = '';
    public string $posisi_y     = '';

    /** @var array<string> */
    public array $fasilitas = [];
    public string $fasilitasBaru = '';

    /** @var \Illuminate\Database\Eloquent\Collection */
    public $buildings;

    /** @var \Illuminate\Database\Eloquent\Collection */
    public $floors;

    protected array $rules = [
        'kode_ruangan'   => 'required|string|max:20',
        'nama'           => 'required|string|max:100',
        'floor_id'       => 'required|integer|min:1',
        'building_id'    => 'required|integer|min:1',
        'tipe'           => 'required|in:kelas,laboratorium,kantor,aula,toilet,mushola',
        'kapasitas'      => 'required|integer|min:0',
        'status'         => 'required|in:tersedia,digunakan,pemeliharaan',
    ];

    public function mount(?int $roomId = null): void
    {
        $this->buildings = Building::orderBy('nama')->get();
        $this->floors    = collect();
        $this->roomId    = $roomId;

        if ($roomId) {
            $room = Room::with(['floor.building', 'facilities'])->findOrFail($roomId);

            $this->kode_ruangan  = $room->kode_ruangan;
            $this->nama          = $room->nama;
            $this->tipe          = $room->tipe;
            $this->kapasitas     = $room->kapasitas;
            $this->status        = $room->status;
            $this->alasan_status = $room->alasan_status ?? '';
            $this->posisi_x      = (string) ($room->posisi_x ?? '');
            $this->posisi_y      = (string) ($room->posisi_y ?? '');
            $this->floor_id      = $room->floor_id;
            $this->building_id   = $room->floor->building_id;
            $this->fasilitas     = $room->facilities->pluck('nama_fasilitas')->toArray();

            $this->floors = Floor::where('building_id', $this->building_id)->orderBy('nomor_lantai')->get();
        }
    }

    public function updatedBuildingId(): void
    {
        $this->floor_id = 0;
        $this->floors   = $this->building_id
            ? Floor::where('building_id', $this->building_id)->orderBy('nomor_lantai')->get()
            : collect();
    }

    public function addFasilitas(): void
    {
        $f = trim($this->fasilitasBaru);
        if ($f !== '' && !in_array($f, $this->fasilitas, true)) {
            $this->fasilitas[]   = $f;
        }
        $this->fasilitasBaru = '';
    }

    public function removeFasilitas(int $index): void
    {
        array_splice($this->fasilitas, $index, 1);
    }

    public function save(): void
    {
        $this->validate(array_merge($this->rules, [
            'kode_ruangan' => 'required|string|max:20|unique:rooms,kode_ruangan' .
                ($this->roomId ? ",{$this->roomId}" : ''),
        ]));

        $data = [
            'floor_id'      => $this->floor_id,
            'kode_ruangan'  => $this->kode_ruangan,
            'nama'          => $this->nama,
            'tipe'          => $this->tipe,
            'kapasitas'     => $this->kapasitas,
            'status'        => $this->status,
            'alasan_status' => $this->alasan_status ?: null,
            'posisi_x'      => $this->posisi_x !== '' ? (float) $this->posisi_x : null,
            'posisi_y'      => $this->posisi_y !== '' ? (float) $this->posisi_y : null,
        ];

        $changeLog = app(ChangeLogService::class);

        if ($this->roomId) {
            $room    = Room::findOrFail($this->roomId);
            $oldData = $room->toArray();
            $room->update($data);
            $changeLog->logUbah('rooms', $room->id, $oldData, $room->fresh()->toArray());
        } else {
            $room = Room::create($data);
            $changeLog->logTambah('rooms', $room->toArray());
        }

        // Sync fasilitas
        $room->facilities()->delete();
        foreach ($this->fasilitas as $nama) {
            Facility::create(['room_id' => $room->id, 'nama_fasilitas' => $nama]);
        }

        session()->flash('success', $this->roomId ? 'Ruangan berhasil diperbarui.' : 'Ruangan berhasil ditambahkan.');

        redirect()->route('admin.rooms.index');
    }

    public function render()
    {
        return view('livewire.room-form');
    }
}
