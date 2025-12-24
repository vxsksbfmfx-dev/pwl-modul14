<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Facade\FlareClient\Http\Response;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response as HttpFoundationResponse;

class mahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::orderBy('created_at', 'DESC')->paginate(5);
        $response = [
            'message' => 'Data Mahasiswa',
            'data' => $mahasiswa,
        ];
        return response()->json($response, HttpFoundationResponse::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
    "nim_mahasiswa"      => ['required'],
    "nama_mahasiswa"     => ['required'],
    "angkatan_mahasiswa" => ['required'],
    "kd_prodi"           => ['required']
    ]);

    if ($validator->fails()) {
        return response()->json(
        $validator->errors(),
        HttpFoundationResponse::HTTP_UNPROCESSABLE_ENTITY
    );
    }

    try {
        $mahasiswa = Mahasiswa::create($request->all());

        $response = [
        'message' => 'Berhasil disimpan',
        'data'    => $mahasiswa,
    ];

    return response()->json($response, HttpFoundationResponse::HTTP_CREATED);

    } catch (QueryException $e) {

    return response()->json([
        'message' => "Gagal " . $e->errorInfo,
    ]);
    }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    $mahasiswa = Mahasiswa::where('nim_mahasiswa', $id)->first();

    if (!$mahasiswa) {
        return response()->json([
            "success" => false,
            "message" => "Mahasiswa tidak ditemukan",
        ], 404);
    }

    return response()->json([
        "success"  => true,
        "message"  => "Data Mahasiswa ditemukan.",
        "data"     => $mahasiswa,
    ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::where('nim_mahasiswa', $id)->first();

    if (!$mahasiswa) {
    return response()->json([
        "success" => false,
        "message" => "Mahasiswa tidak ditemukan",
    ], 404);
    }

    $mahasiswa->update($request->all());

    return response()->json([
    "success" => true,
    "message" => "Data Mahasiswa telah diubah.",
    "data"    => $mahasiswa,
    ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deletedRows = Mahasiswa::where('nim_mahasiswa', $id)->delete();

    return response()->json([
    "success" => true,
    "message" => "Data Mahasiswa berhasil dihapus.",
    "data"    => $deletedRows,
]);

    }
}
