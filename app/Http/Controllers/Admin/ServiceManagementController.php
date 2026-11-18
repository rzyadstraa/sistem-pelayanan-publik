<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceManagementController extends Controller
{
    public function index()
    {
        $services = Service::withCount('applications')->get();
        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:10|unique:services,kode',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'sla_hari' => 'required|integer|min:1|max:30',
        ]);

        // Pastikan kode selalu uppercase
        $data['kode'] = strtoupper(trim($data['kode']));

        Service::create($data);

        return back()->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:10|unique:services,kode,' . $service->id,
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'sla_hari' => 'required|integer|min:1|max:30',
        ]);

        $data['kode'] = strtoupper(trim($data['kode']));

        $service->update($data);

        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->applications()->exists()) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena sudah digunakan dalam permohonan.');
        }

        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}
