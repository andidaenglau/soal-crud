<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::orderBy('nama', 'asc');

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal_registrasi', [$request->start_date, $request->end_date]);
        }

        $customers = $query->paginate(10);
        return response()->json($customers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_telepon' => 'required',
            'tanggal_registrasi' => 'required|date',
        ]);

        Customer::create($request->all());
        return response()->json(['message' => 'Customer berhasil ditambahkan']);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update($request->all());
        return response()->json(['message' => 'Customer berhasil diupdate']);
    }

    public function show($id)
    {
        $customer = Customer::findOrFail($id);
        return response()->json($customer);
    }

    public function destroy($id)
    {
        Customer::findOrFail($id)->delete();
        return response()->json(['message' => 'Customer berhasil dihapus']);
    }
}
