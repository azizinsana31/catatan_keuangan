<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Keuangan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-200 min-height-screen">

    <nav class="bg-blue-600 shadow-sm mb-8">
        <div class="max-w-4xl mx-auto px-4 flex justify-between items-center h-16">
            <div class="flex items-center gap-6">
                <a href="/dashboard" class="text-xl font-bold text-white">FinTrack</a>
                
                <div class="flex gap-4">
                    <a href="/dashboard" class="text-sm font-medium {{ Request::is('dashboard') ? 'text-white font-bold' : 'text-gray-600 hover:text-white' }}">Dashboard</a>
                    <a href="/pemasukan" class="text-sm font-medium {{ Request::is('pemasukan*') ? 'text-white font-bold' : 'text-gray-600 hover:text-white' }}">Pemasukan</a>
                    <a href="/pengeluaran" class="text-sm font-medium {{ Request::is('pengeluaran*') ? 'text-white font-bold' : 'text-gray-600 hover:text-white-600' }}">Pengeluaran</a>
                </div>
            </div>
           <div class="flex items-center gap-4">
                <span class="text-sm text-white font-medium">👤 {{ Auth::user()->name }}</span>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-700 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 pb-12">
        @yield('content')
    </div>

</body>
</html>