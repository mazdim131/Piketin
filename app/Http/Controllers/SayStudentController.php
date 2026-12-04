<?php

namespace App\Http\Controllers;

use App\Models\SayStudent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class SayStudentController extends Controller
{
    public function sayStudent(Request $request)
    {
        $userId = Auth::id();
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';

        if ($request->ajax()) {
            $query = SayStudent::with('user')->orderByDesc('id');

            if (! $isAdmin) {
                $query->where('id_user', $userId);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('username', function ($row) {
                    return $row->user?->full_name ?? 'Unknown';
                })
                ->addColumn('method', function ($row) {
                    return $row->method;
                })
                ->addColumn('tanggal_meet', function ($row) {
                    return $row->tanggal_meet ? $row->tanggal_meet->format('d-m-Y') : '-';
                })
                ->addColumn('description', function ($row) {
                    return $row->description ?? '-';
                })
                ->rawColumns(['method'])
                ->make(true);
        }

        $siswa = [];
        if ($isAdmin) {
            $roomId = Auth::user()?->room_id;
            $siswa = User::query()
                ->when($roomId, fn ($q) => $q->where('room_id', $roomId))
                ->where('role', 'siswa')
                ->orderBy('firstName')
                ->orderBy('lastName')
                ->get();
        }

        $total = $isAdmin
            ? SayStudent::count()
            : SayStudent::where('id_user', $userId)->count();

        return view('sayStudent', [
            'siswa' => $siswa,
            'isAdmin' => $isAdmin,
            'total' => $total,
        ]);
    }

    public function store(Request $request)
    {
        if (! Auth::check()) {
            return back()->with('error', 'Anda harus login terlebih dahulu!');
        }

        $isAdmin = Auth::user()->role === 'admin';

        $rules = [
            'method' => ['required', 'in:Online,Offline'],
            'description' => ['nullable', 'string', 'max:255'],
        ];

        if ($isAdmin) {
            $rules['id_user'] = ['required', 'exists:ms_user,id'];
            $rules['tanggal_meet'] = ['nullable', 'date'];
        }

        $validated = $request->validate($rules, [
            'method.required' => 'Metode wajib dipilih!',
            'method.in' => 'Metode tidak valid!',
            'description.max' => 'Deskripsi maksimal 255 karakter!',
            'id_user.required' => 'Siswa wajib dipilih!',
            'id_user.exists' => 'Siswa tidak ditemukan!',
            'tanggal_meet.date' => 'Format tanggal meet tidak valid!',
        ]);

        $idUser = $isAdmin ? $validated['id_user'] : Auth::id();

        SayStudent::create([
            'id_user' => $idUser,
            'method' => $validated['method'],
            'tanggal_meet' => $isAdmin ? ($validated['tanggal_meet'] ?? null) : null,
            'description' => $validated['description'] ?? 'melakukan kegiatan sapa siswa',
        ]);

        return back()->with('success', 'Data Sapa Siswa berhasil disimpan!');
    }
}
