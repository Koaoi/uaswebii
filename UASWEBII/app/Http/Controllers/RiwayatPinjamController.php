<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Profile;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class RiwayatPinjamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $iduser = Auth::id();
        $profile = Profile::where('users_id',$iduser)->first();
        $peminjam = Peminjaman::with(['user','buku'])->orderBy('updated_at','desc')->get();
        $pinjamanUser = Peminjaman::where('users_id',$iduser)->get();
        return view('peminjaman.tampil',['profile'=>$profile,'peminjam'=>$peminjam,'pinjamanUser'=>$pinjamanUser]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $iduser = Auth::id();
        $profile = Profile::where('users_id',$iduser)->first();
        $buku = Buku::where('status','In Stock')->get();
        $user = User::all();

        if(Auth::user()->isAdmin == 1){
            $peminjam = Profile::where('users_id','>','1')->get();
        }
        else {
            $peminjam = $profile;
        }

        return view('peminjaman.tambah',['profile'=>$profile,'users'=>$user,'buku'=>$buku, 'peminjam'=>$peminjam]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate(
        [
            'users_id'=>'required',
            'buku_id'=>'required'
        ],
        [
            'users_id.required'=> 'Harap Masukan Nama Peminjam',
            'buku_id.required'=> 'Masukan Buku yang akan dipinjam'
        ]
    );
        $request['tanggal_pinjam'] = Carbon::now()->toDateString();
        $request['tanggal_wajib_kembali'] = Carbon::now()->addDay(7)->toDateString();

        $buku = Buku::findOrFail($request->buku_id)->only('status');

        $count = Peminjaman::where('users_id',$request->users_id)->where('tanggal_pengembalian',null)->count();

        if($count >= 3) {
            Alert::warning('Gagal', 'User telah mencapai limit untuk meminjam buku');
            return redirect('/peminjaman/create');
        }
        else {
            try {
                DB::beginTransaction();
                // Proses insert tabel riwayat_pinjam
                Peminjaman::create($request->all());
                // Proses update tabel buku
                $buku = Buku::findOrFail($request->buku_id);
                $buku->status = 'dipinjam';
                $buku->save();
                DB::commit();

                Alert::success('Berhasil', 'Berhasil Meminjam Buku');
                return redirect('/peminjaman');

            } catch (\Throwable $th) {
                DB::rollback();
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Cetak riwayat peminjaman user yang sedang login
     */
    public function cetakRiwayatSaya()
    {
        $iduser = Auth::id();
        $profile = Profile::where('users_id', $iduser)->first();
        $pinjamanUser = Peminjaman::with(['user', 'buku'])
                                  ->where('users_id', $iduser)
                                  ->orderBy('tanggal_pinjam', 'desc')
                                  ->get();
        
        // Gunakan app()->make untuk mendapatkan instance PDF
        $dompdf = app()->make('dompdf.wrapper');
        $dompdf->loadView('peminjaman.cetak-riwayat-saya', compact('profile', 'pinjamanUser'));
        $dompdf->setPaper('A4', 'portrait');
        
        return $dompdf->stream('riwayat-peminjaman-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Cetak bukti peminjaman per transaksi
     */
    public function cetakPeminjaman($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);
        
        // Cek apakah user berhak mengakses data ini
        if (Auth::user()->isAdmin != 1 && $peminjaman->users_id != Auth::id()) {
            Alert::error('Gagal', 'Anda tidak memiliki akses ke data ini');
            return redirect('/peminjaman');
        }
        
        // Gunakan app()->make untuk mendapatkan instance PDF
        $dompdf = app()->make('dompdf.wrapper');
        $dompdf->loadView('peminjaman.cetak-bukti', compact('peminjaman'));
        $dompdf->setPaper('A4', 'portrait');
        
        return $dompdf->stream('bukti-peminjaman-' . $id . '.pdf');
    }
}