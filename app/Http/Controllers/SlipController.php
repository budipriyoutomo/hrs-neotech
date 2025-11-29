<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SlipImport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Models\Slip;
use App\Exports\SlipTemplateExport;
use App\Jobs\SendSalaryJob;

class SlipController extends Controller
{ 
    public function import(Request $request) {
        $request->validate([
        'xlsx_file' => 'required|file|mimes:xlsx|max:5120', // 5MB
        ]);

        Excel::import(new SlipImport, $request->file('xlsx_file'));
        return back()->with('success', 'Data berhasil diimpor!');
    }
    public function exportTemplate() {
        return Excel::download(new SlipTemplateExport, 'template-slip.xlsx');
    }

    public function generatePdf() {
        $pdf = Pdf::loadView('slip.pdf');
        return $pdf->download('slip.pdf');
    }

    public function sendEmail(Request $request) {
        $data = [
            'title' => 'Slip Gaji',
            'body' => 'Ini adalah slip gaji Anda.'
        ];

        Mail::send('emails.slip', $data, function($message) use ($request) {
            $message->to($request->email)
                    ->subject('Slip Gaji Anda');
        });

        return back()->with('success', 'Email berhasil dikirim!');
    }
public function batchIndex()
{
    $query = Slip::query();

    // Filter by nama
    if (request('nama')) {
        $query->where('nama', 'like', '%' . request('nama') . '%');
    }

    // Filter by NIK
    if (request('nik')) {
        $query->where('nik', 'like', '%' . request('nik') . '%');
    }

    // Filter by cabang
    if (request('cabang')) {
        $query->where('cabang', 'like', '%' . request('cabang') . '%');
    }

    // Filter by periode
    if (request('periode')) {
        $query->where('periode', request('periode'));
    }

    // Urutkan dan paginate
    $salarySlips = $query->orderBy('periode', 'desc')->paginate(10);

    // Ambil daftar periode untuk dropdown filter
    $allPeriodes = Slip::select('periode')->distinct()->orderBy('periode', 'desc')->pluck('periode');

    return view('salary_slips.index', compact('salarySlips', 'allPeriodes'));
}


    public function sendBatch(Request $request)
    { 
        $ids = $request->input('slip_ids', []);
        $slips = Slip::whereIn('id', $ids)->get();
          
        foreach ($slips as $slip) { 
            dispatch(new SendSalaryJob($slip));
        }
 
        return back()->with('status', count($slips) . ' slip berhasil dimasukkan ke queue untuk dikirim!');
    }
}
