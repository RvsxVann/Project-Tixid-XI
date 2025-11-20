<?php

namespace App\Http\Controllers;

use App\Models\movie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Exports\MovieExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use App\Models\Schedule;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = movie::all(); //eloquent
        return view('admin.movie.index', compact('movies'));
    }

    public function chartData()
    {

        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();
        // Karna chart hanya perlu jumlah, jd hitung dengan count();
        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data
        ]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            // mime:type => jenis file
            'poster' => 'required|mimes:jpeg,png,jpg,webp,svg',
            'description' => 'required|min:10',
        ], [
            'title.required' => 'Judul film wajib diisi',
            'duration.required' => 'Durasi film wajib diisi',
            'genre.required' => 'Genre film wajib diisi',
            'director.required' => 'Director film wajib diisi',
            'age_rating.required' => 'Rating usia wajib diisi',
            'age_rating.numeric' => 'Rating usia harus berupa angka',
            'poster.required' => 'Poster film wajib diupload',
            'poster.mimes' => 'Format poster harus berupa jpg, jpeg, png, webp, atau svg',
            'description.required' => 'Sinopsis film wajib diisi',
            'description.min' => 'Sinopsis film harus diisi minimal 10 karakter',
        ]);

        // ambil file yang di upload -> $request->file('nama_input)
        $gambar = $request->file('poster');
        // buat nama baru di filenya, agar menghindari nama file yang sama
        // nama file yang diinginkan = <random>-poster.<ekstensi file>
        // getClientOriginalExtension() -> mengambil ekstensi file aslinya
        $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
        // simpan file yang diupload ke dalam folder public/storage/posters
        // storeAs('nama_folder', 'nama_file', 'disk') : format menyimpan file
        $path = $gambar->storeAs('poster', $namaGambar, 'public');

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path, // path berisi lokasi file yang disimpan
            'description' => $request->description,
            'actived' => 1,
        ]);

        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Data film gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            // mimes => bentuk file yang diizinkan untuk diupload
            'poster' => 'mimes:jpg,jpeg,png,webp,svg',
            'description' => 'required|min:10',
        ], [
            'title.required' => 'Judul film wajib diisi',
            'duration.required' => 'Durasi film wajib diisi',
            'genre.required' => 'Genre film wajib diisi',
            'director.required' => 'Director film wajib diisi',
            'age_rating.required' => 'Rating usia wajib diisi',
            'age_rating.numeric' => 'Rating usia harus berupa angka',
            'poster.mimes' => 'Format poster harus berupa jpg, jpeg, png, webp, atau svg',
            'description.required' => 'Sinopsis film wajib diisi',
            'description.min' => 'Sinopsis film harus diisi minimal 10 karakter',
        ]);

        // data sebelumnya
        $movie = Movie::find($id);
        if ($request->file('poster')) {
            // storage_path() : cek apakah ada file sebelumnya di folder app/public/storage
            $fileSebelumnya = storage_path('app/public/' . $movie['poster']);
            if (file_exists($fileSebelumnya)) {
                // hapus file sebelumnya
                unlink($fileSebelumnya);
            }

            // ambil file yang di upload -> $request->file('nama_input)
            $gambar = $request->file('poster');
            // buat nama baru di filenya, agar menghindari nama fil yang sama
            // nama file eyang diinginkan = <random>-poster.<ekstensi file>
            // getClientOriginalExtension() -> mengambil ekstensi file aslinya
            $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
            // simpan file yang diupload ke dalam folder public/storage/posters
            // storeAs('nama_folder', 'nama_file', 'disk') : format menyimpan file
            $path = $gambar->storeAs('poster', $namaGambar, 'public');
        }


        $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            // ?? sebelum ?? (if) setelah ?? (else)
            // kalau ada $path (poster baru), ambil sata baru. kalau tdiak ada, ambil data dri $movie sebelumnya
            'poster' => $path ?? $movie['poster'], // path berisi lokasi file yang disimpan
            'description' => $request->description,
            'actived' => 1,
        ]);

        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil diubah');
        } else {
            return redirect()->back()->with('error', 'Data film gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
$schedules = Schedule::where('movie_id', $id)->count();
if ($schedules){
    return redirect()->route('admin.movies.index')->with('failed', 'tidak dapat menghapus data bioskop! data tertaut dengan jadwal tayang');
}

        // menghapus data
        $movie = Movie::find($id);
        if ($movie->poster) {
            // storage_path() : cek apakah ada file sebelumnya di folder app/public/storage
            $fileSebelumnya = storage_path('app/public/' .  $movie['poster']);
            if (file_exists($fileSebelumnya)) {
                // hapus file sebelumnya
                unlink($fileSebelumnya);
            }
        }

        $deleteData = Movie::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.movies.index')->with('success','Berhasil menghapus data film');
        } else {
            return redirect()->back()->with('failed','Gagal menghapus data film');
        }
    }

    public function inactive($id)
    {
        $inactiveMovie = Movie::where('id', $id)->update([
            'actived'=> 0
        ]);
        if ($inactiveMovie) {
            return redirect()->route('admin.movies.index')->with('success','Berhasil non-aktifkan film');
        } else {
            return redirect()->back()->with('failed','Gagal non-aktifkan film');
        }
    }

    public function nonaktif($id)
    {
        $movie = Movie::find($id);
        $newStatus = $movie->actived ? 0 : 1;
        $updateMovie = Movie::where('id', $id)->update([
            'actived' => $newStatus
        ]);

        if($updateMovie){
            $message = $newStatus ? 'Berhasil mengaktifkan film' : 'Berhasil menonaktifkan film';
            return redirect()->route('admin.movies.index')->with('success', $message);
        } else {
            return redirect()->back()->with('failed','Gagal mengubah status film');
        }
    }

    public function home(){

        // where ('field' , 'value') -> mencari data
        // get() -> mengambil semua data dari hasil pencarian/filter
        // mengurutkan -> orderBy('field', 'ASC/DESC') : ASC = ascending (terlama-terbaru), DESC = descending (terbaru-terlama)
        // limit(Angka) -> mengambil sejumlah data yg ditentukan

        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));

    }

    public function homeAllMovies(request $request){
        // ambil value input search name = "search_movie"
        $title = $request->search_movie;
        // cek jika input search ada isinya, maka cati data
        if ($title != ""){
            // LIKE: mencari data yang menganduyng kata tertentu
            // % depan : mencari kata belakang,
            // %belakang : mencari kata depan
            // % depan belakang mencari kata di depan dan blakang
            $movies = Movie::where('title', 'LIKE', '%' . $title . '%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }
        return view('home_movies', compact('movies'));

    }

    public function movieSchedules($movie_id, Request $request){
        // ambil data dri href="?Price=ASC" tanda tanya
        $priceSort = $request->price;
        // ambil data film beserta schedule dan bioskop pd schedule
        // schedules.cinema -> karena relasi cinemanya ada di
        // schedules bukan di movie
        // first() -> ambil satu data movie
        if($priceSort){
            // karena price adanya di schedules bukan movi, jadi urutkan datanya dari schedules (relasi)
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function($q) use ($priceSort){
                // 'schedules' -> function($q){...} melakukan filter pada relasi
                //  $q yang mewakilkan model Schedule
                $q->orderBy('price', $priceSort);
            }, 'schedules.cinema'])->first();
        } else {
        $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        }
        return view('schedule.detail-film', compact('movie'));
    }

     /**
     * Export to excel
     */

    public function export()
    {
        $fileName = 'data-film.xlsx';
        //download : mengunduh file
        return Excel::download(new MovieExport, $fileName);
    }

    public function trash(){
        $movieTrash = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movieTrash'));
    }

    public function restore($id){
        $restoreMovie = Movie::onlyTrashed()->find($id);
        $restoreMovie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil dikembalikan.');
    }

    public function deletePermanent($id)  {
        $deleteMovie = Movie::onlyTrashed()->find($id);
        $deleteMovie->forceDelete() ;
        return redirect()->back()->with('success', 'Data film berhasil dihapus permanen.');
    }

    public function datatables(){
        $movies = Movie::query();
        return DataTables::of($movies)
        ->addIndexColumn()
        ->addColumn('poster_img', function($movie){
            $url = asset('storage/'. $movie->poster);
            return '<img src="'.$url.'" width="70"/>';
        })
        ->addColumn('actived_badge', function($movie){
            if ($movie->actived){
                return '<span class="badge bg-success">Aktif</span>';
            } else {
                return '<span class="badge bg-danger">Non-Aktif</span>';
            }
        })
        ->addColumn('action', function($movie){
            $btnDetail = '<button type="button" class="btn btn-secondary" onclick=\'showModal('. json_encode($movie) .')\'>Detail</button>';
            $btnEdit = '<a href="'. route('admin.movies.edit', $movie->id) .'" class="btn btn-primary ms-2">Edit</a>';
            $btnDelete = '
            <form action="'. route('admin.movies.delete', $movie->id) .'" method="POST" class="d-inline m-2">
                '. csrf_field() .'
                '. method_field("DELETE") .'
                <button type="submit" class="btn btn-danger">Hapus</button>
                </form>';
                $btnToggle = '';
                if($movie->actived){
                    $btnToggle = '
                    <form action="'. route('admin.movies.nonaktif', $movie->id) .'" method="POST" class="display:inline-block mt-3">
                '. csrf_field() .'
                '. method_field('PATCH') .'
                <button type="submit" class="btn btn-warning">Non-Aktif</button>
                </form>';
                } else {
                    $btnToggle = '
                    <form action="'. route('admin.movies.nonaktif', $movie->id) .'" method="POST" class="display:inline-block mt-3">
                '. csrf_field() .'
                '. method_field('PATCH') .'
                <button type="submit" class="btn btn-success">Aktifkan</button>
                </form>';
                }

                return '<div class="d-flex justify-content-center align-items-center gap-2">'. $btnDetail . $btnEdit . $btnDelete . $btnToggle . '</div>';
        })
        ->rawColumns(['poster_img', 'actived_badge', 'action'])
        ->make(true);
    }
}
