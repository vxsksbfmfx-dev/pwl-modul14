<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prodi;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response as HttpFoundationResponse;

class prodiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodi = Prodi::orderBy('created_at', 'DESC')->paginate(5);

        return response()->json([
            'success' => true,
            'message' => 'Data Prodi',
            'data' => $prodi,
        ], HttpFoundationResponse::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "kd_prodi"   => ['required', 'unique:prodi'],
            "nama_prodi" => ['required']
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], HttpFoundationResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $prodi = Prodi::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data Prodi berhasil disimpan',
                'data'    => $prodi,
            ], HttpFoundationResponse::HTTP_CREATED);

        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => "Gagal menyimpan: " . $e->errorInfo[2],
            ], HttpFoundationResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $prodi = Prodi::where('kd_prodi', $id)->first();

        if (!$prodi) {
            return response()->json([
                "success" => false,
                "message" => "Data Prodi tidak ditemukan",
            ], HttpFoundationResponse::HTTP_NOT_FOUND);
        }

        return response()->json([
            "success" => true,
            "message" => "Data Prodi ditemukan",
            "data"    => $prodi,
        ], HttpFoundationResponse::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $prodi = Prodi::where('kd_prodi', $id)->first();

        if (!$prodi) {
            return response()->json([
                "success" => false,
                "message" => "Data Prodi tidak ditemukan",
            ], HttpFoundationResponse::HTTP_NOT_FOUND);
        }

        try {
            $prodi->update($request->all());

            return response()->json([
                "success" => true,
                "message" => "Data Prodi telah diubah",
                "data"    => $prodi,
            ], HttpFoundationResponse::HTTP_OK);

        } catch (QueryException $e) {
            return response()->json([
                "success" => false,
                "message" => "Gagal update: " . $e->errorInfo[2],
            ], HttpFoundationResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $prodi = Prodi::where('kd_prodi', $id)->first();

        if (!$prodi) {
            return response()->json([
                "success" => false,
                "message" => "Data Prodi tidak ditemukan",
            ], HttpFoundationResponse::HTTP_NOT_FOUND);
        }

        $prodi->delete();

        return response()->json([
            "success" => true,
            "message" => "Data Prodi berhasil dihapus",
        ], HttpFoundationResponse::HTTP_OK);
    }
}
