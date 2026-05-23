@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Ringkasan Keuangan</h1>
        <p class="text-sm text-gray-500">Pantau kondisi keuanganmu secara real-time.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-600 text-white p-6 rounded-2xl shadow-md shadow-blue-100">
            <span class="text-sm font-medium opacity-80">Sisa Saldo</span>
            <h3 class="text-3xl font-bold mt-1">Rp {{ number_format($balance, 0, ',', '.') }}</h3>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <span class="text-sm font-medium text-gray-400">Total Pemasukan</span>
            <h3 class="text-3xl font-bold text-green-600 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <span class="text-sm font-medium text-gray-400">Total Pengeluaran</span>
            <h3 class="text-3xl font-bold text-red-600 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div>
            <h4 class="font-bold text-gray-800">Butuh mencatat transaksi baru?</h4>
            <p class="text-sm text-gray-400">Pilih salah satu menu di bawah atau gunakan navigasi di atas.</p>
        </div>
        <div class="flex gap-3">
            <a href="/pemasukan" class="px-4 py-2 bg-green-50 text-green-700 text-sm font-bold rounded-xl hover:bg-green-100 transition">
                + Catat Pemasukan
            </a>
            <a href="/pengeluaran" class="px-4 py-2 bg-red-50 text-red-700 text-sm font-bold rounded-xl hover:bg-red-100 transition">
                - Catat Pengeluaran
            </a>
        </div>
    </div>
</div>
@endsection