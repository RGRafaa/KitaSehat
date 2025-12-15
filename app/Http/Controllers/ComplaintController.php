<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\Client;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class ComplaintController extends Controller
{
    /**
     * HALAMAN CLIENT (LIST COMPLAINT)
     * Menggunakan $client->id sebagai Foreign Key.
     */
    public function indexClient()
    {
        $client = Client::where('user_id', Auth::id())->first();

        $complaints = Complaint::with([ 'responses'])
            ->where('client_id', $client->id)
            ->latest()
            ->get();

        return view('client.index', compact('complaints'));
    }

    /**
 * HALAMAN STAFF (LIST SEMUA COMPLAINT)
 */
    public function indexStaff()
    {
        // Staff bisa lihat SEMUA complaints dari semua client
        $complaints = Complaint::with(['client.user', 'responses'])
            ->latest()
            ->get();

        return view('staff.complaints.index', compact('complaints'));
    }


    public function create()
    {
        return view('client.create');
    }

    /**
     * HALAMAN STAFF (LIST SEMUA COMPLAINT)
     */


    public function edit($id)
    {
        $complaint = Complaint::findOrFail($id);
        return view('staff.complaints.edit', compact('complaint'));
    }

    /**
     * STORE UNTUK CLIENT
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|min:20',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'date' => 'required|date_format:Y-m-d',
        ], [
            'description.required' => 'Keluhan harus diisi',
            'description.min' => 'Keluhan minimal 20 karakter',
            'attachment.mimes' => 'Format file harus JPG, JPEG, PNG, atau PDF',
            'date.required' => 'Tanggal keluhan harus diisi',
            'date.date_format' => 'Format tanggal tidak valid',
        ]);
        $filename = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            // Pindahkan file ke storage/app/public/complaints
            $file->storeAs('complaints', $filename, 'public');
        }
        $client = Client::where('user_id', Auth::id())->first();
        if (!$client) {
            // Jika user belum punya entri di tabel clients
            return redirect()->back()->withInput()->with('error', 'Data klien belum lengkap. Silakan lengkapi profil Anda.');
        }
        Complaint::create([
            'client_id' => $client->id,
            'staff_id' => null,
            // HATI-HATI: Hanya gunakan kolom 'name' jika benar-benar ada di tabel 'complaints'.
            // Jika tidak, hapus baris ini: 'name' => Auth::user()->name,
            'name' => Auth::user()->name,
            'description' => $request->description,
            'attachment' => $filename,
            'date' => $request->date,
            'staff_notes' => null,
            'status' => 'open',
        ]);
        return redirect()->route('client.index')->with('success', 'Keluhan berhasil dikirim!');
    }

    /**
     * UPDATE COMPLAINT OLEH STAFF (Perbaikan Logika Validasi)
     * Fungsi ini diubah agar sesuai dengan validasi yang Anda tetapkan (meminta staff_notes).
     */
    public function update(Request $request, $id)
    {
        // Validasi yang sama dengan responseUpdate (asumsi ini adalah fungsi balasan)
        $request->validate([
            'staff_notes' => 'required|string|min:10',
            'status' => 'required|in:open,pending,close     d',
        ], [
            'staff_notes.required' => 'Balasan harus diisi',
            'staff_notes.min' => 'Balasan minimal 10 karakter',
            'status.required' => 'Status harus dipilih',
            'status.in' => 'Status tidak valid',
        ]);

        $complaint = Complaint::findOrFail($id);

        $complaint->update([
            // Tidak ada 'description' yang di-update di sini, ganti dengan staff_notes
            'staff_notes' => $request->staff_notes,
            'status' => $request->status,
            'staff_id' => Auth::id(), // Staff yang merespon
        ]);

        return redirect()->route('staff.complaints.index')->with('success', 'Balasan berhasil dikirim!');
    }

    /**
     * DELETE UNTUK STAFF
     */
    public function delete($id)
    {
        Complaint::destroy($id);
        return back()->with('success', 'Keluhan berhasil dihapus!');
    }

    public function chartDate()
    {
        // Ambil bulan sekarang
        $month = now()->format('m');

        $complaints = Complaint::whereMonth('date', $month)
            ->get()
            ->groupBy(function ($complaint) {
                // Group berdasarkan tanggal (Y-m-d)
                return Carbon::parse($complaint->date)->format('Y-m-d');
            })
            ->toArray();

        $labels = array_keys($complaints);
        $data = [];

        foreach ($complaints as $item) {
            array_push($data, count($item));
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }

    public function chartDashboard()
    {
        // ===== BAR CHART (PER HARI DALAM BULAN INI) =====
        $month = now()->format('m');
        $complaintsDate = Complaint::whereMonth('date', $month)
            ->get()
            ->groupBy(function ($complaint) {
                return Carbon::parse($complaint->date)->format('Y-m-d');
            })
            ->toArray();
        $dateLabels = array_keys($complaintsDate);
        $dateData = [];

        foreach ($complaintsDate as $items) {
            $dateData[] = count($items);
        }

        // ===== PIE CHART (STATUS) =====
        $open = Complaint::where('status', 'open')->count();
        $pending = Complaint::where('status', 'pending')->count();
        $closed = Complaint::where('status', 'closed')->count();

        return response()->json([
            'bar' => [
                'labels' => $dateLabels,
                'data' => $dateData
            ],
            'pie' => [
                'labels' => ['Open', 'Pending', 'Closed'],
                'data' => [$open, $pending, $closed]
            ]
        ]);
    }

    public function dataForDataTables()
    {
        $complaints = Complaint::with('client.user')->latest();

        return DataTables::of($complaints)
            ->addIndexColumn()

            ->addColumn('client_name', function ($data) {
                return $data->client->user->name ?? '-';
            })

            ->addColumn('date', function ($data) {
                return Carbon::parse($data->date)->format('d M Y');
            })

            ->addColumn('description', function ($data) {
                return Str::limit($data->description, 50);
            })

            ->addColumn('attachment', function ($data) {
                if ($data->attachment) {
                    return '<a href="' . asset('storage/complaints/' . $data->attachment) . '"
                            target="_blank" class="btn btn-sm btn-primary">
                                <i class="bi bi-file-earmark-arrow-down"></i>
                            </a>';
                }
                return '<span class="text-muted">-</span>';
            })

            ->addColumn('status', function ($data) {
                if ($data->status === 'open') {
                    return '<span class="badge bg-primary">Dibuka</span>';
                } elseif ($data->status === 'pending') {
                    return '<span class="badge bg-warning text-dark">Diproses</span>';
                } else {
                    return '<span class="badge bg-success">Selesai</span>';
                }
            })

            ->addColumn('buttons', function ($data) {
                $btnEdit = '
                    <a href="' . route('staff.complaints.edit', $data->id) . '"
                    class="btn btn-warning btn-sm">
                    Edit
                    </a>';

                $btnDelete = '
                    <form action="' . route('staff.complaints.delete', $data->id) . '"
                        method="POST" onsubmit="return confirm(\'Hapus data ini?\')">
                        ' . csrf_field() .
                        method_field('DELETE') . '
                        <button type="submit" class="btn btn-danger btn-sm ms-2">
                            Hapus
                        </button>
                    </form>';

                return '<div class="d-flex justify-content-center gap-2 m-0">'
                        . $btnEdit . $btnDelete .
                    '</div>';
            })

            ->rawColumns(['attachment', 'status', 'buttons'])
            ->make(true);
    }


    // public function createClient() Dihapus karena redundan

    /**
     * EDIT RESPONSE STAFF
     */


    /**
     * UPDATE RESPONSE STAFF (Dihapus karena update() sudah diperbaiki)
     * Jika Anda tetap ingin memisahkan fungsi ini, beri nama yang lebih jelas.
     */
     // public function responseUpdate(Request $request, $id) { ... } Dihapus/diganti oleh update()
}
