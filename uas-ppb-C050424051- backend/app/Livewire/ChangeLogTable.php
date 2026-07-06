<?php

namespace App\Livewire;

use App\Models\ChangeLog;
use Livewire\Component;
use Livewire\WithPagination;

class ChangeLogTable extends Component
{
    use WithPagination;

    public string $search   = '';
    public string $aksi     = '';
    public string $tabel    = '';
    public string $dateFrom = '';
    public string $dateTo   = '';

    public function updatingSearch(): void  { $this->resetPage(); }
    public function updatingAksi(): void    { $this->resetPage(); }
    public function updatingTabel(): void   { $this->resetPage(); }
    public function updatingDateFrom(): void { $this->resetPage(); }
    public function updatingDateTo(): void   { $this->resetPage(); }

    public function render()
    {
        $logs = ChangeLog::with('admin')
            ->when($this->search, fn ($q) => $q->where(function ($q2) {
                $q2->where('tabel', 'like', "%{$this->search}%")
                   ->orWhereHas('admin', fn ($a) => $a->where('username', 'like', "%{$this->search}%")
                       ->orWhere('nama', 'like', "%{$this->search}%"));
            }))
            ->when($this->aksi,  fn ($q) => $q->where('aksi', $this->aksi))
            ->when($this->tabel, fn ($q) => $q->where('tabel', $this->tabel))
            ->when($this->dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo,   fn ($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->orderByDesc('created_at')
            ->paginate(20);

        $tables = ChangeLog::distinct()->orderBy('tabel')->pluck('tabel');

        return view('livewire.change-log-table', compact('logs', 'tables'));
    }
}
