@extends('layouts.app')

@section('content')
@if($expenses->isEmpty())
    <p>Belum ada data pengeluaran.</p>
@else
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Riwayat Pengeluaran Keuangan</h1>
            
            <button onclick="bukaModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-semibold text-sm transition">
                + Tambah pengeluaran
            </button>
        </div>
        <table class="w-full border-collapse border border-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border border-gray-200 p-3 text-left">No</th>
                    <th class="border border-gray-200 p-3 text-left">Sumber</th>
                    <th class="border border-gray-200 p-3 text-left">Jumlah</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $index => $expense)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-200 p-3">{{ $index + 1 }}</td>
                        <td class="border border-gray-200 p-3">{{ $expense->used_for }}</td>
                        <td class="border border-gray-200 p-3">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                        <td class="border border-gray-200 p-3 text-center">
                            <form action="/pengeluaran/{{ $expense->id }}" method="POST" onsubmit="return confirm('Yakin mau hapus catatan ini?')">
                                @csrf
                                @method('DELETE') 
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@include('pengeluaran.form')

@endsection
