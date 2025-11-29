<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Jobs\SendSalaryJob;
use Illuminate\Support\Facades\DB;
use App\Models\Slip;

class SalarySlipSender extends Component
{ 
    use WithPagination;

    public $slip_ids = [];
    public $selectAll = false;

    public $filter_nama;
    public $filter_nik;
    public $filter_cabang;
    public $filter_periode;

    protected $updatesQueryString = ['filter_nama','filter_nik','filter_cabang','filter_periode'];

    public $jobs = [];

    // Pilih semua checkbox
    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->slip_ids = $this->salarySlipsQuery() 
                ->pluck('id')
                ->toArray();
        } else {
            $this->slip_ids = [];
        }
    }


    // Kirim slip terpilih
    public function sendSelectedSlips()
    {
        if(empty($this->slip_ids)){ 
            return;
        }

        
        $ids = $this->slip_ids;
        $slips = Slip::whereIn('id', $ids)->get();
          
        foreach ($slips as $slip) { 
            dispatch(new SendSalaryJob($slip));
        }
        /*
        foreach($this->slip_ids as $id){
            SendSalaryJob::dispatch($id);
        }*/

        $this->slip_ids = [];
        $this->selectAll = false;

        $this->loadJobs();
 
    }

    // Query dengan filter
    public function salarySlipsQuery()
    {
        $query = Slip::query();

        if($this->filter_nama) {
            $query->where('nama','like','%'.$this->filter_nama.'%');
        }
        if($this->filter_nik) {
            $query->where('nik',$this->filter_nik);
        }
        if($this->filter_cabang) {
            $query->where('cabang',$this->filter_cabang);
        }
        if($this->filter_periode) {
            $query->where('periode',$this->filter_periode);
        }

        return $query->orderBy('nama');
    }

    // Load jobs terbaru
    public function loadJobs()
    {
        $this->jobs = DB::table('jobs')->latest()->limit(10)->get();
    }

    // Reset filter
    public function resetFilters()
    {
        $this->filter_nama = null;
        $this->filter_nik = null;
        $this->filter_cabang = null;
        $this->filter_periode = null;
        $this->resetPage();
    }

    public function updated($property)
    {
        if (in_array($property, ['filter_nama', 'filter_nik', 'filter_cabang', 'filter_periode'])) {
            $this->resetPage();
            $this->selectAll = false;
            $this->slip_ids = [];
        }
    }


    public function render()
    {
        $salarySlips = $this->salarySlipsQuery()->paginate(10);

        // Sinkronisasi checkbox selectAll dengan isi slip_ids
        $this->selectAll = $salarySlips->pluck('id')->diff($this->slip_ids)->isEmpty();

        return view('livewire.salary-slip-sender', [
            'salarySlips' => $salarySlips,
            'jobs' => $this->jobs, // jobs akan diupdate lewat polling
        ]);
    }

}
