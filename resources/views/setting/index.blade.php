@extends('layout.app')

@section('title', 'Setting Jam Kerja')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Pengaturan Jam Kerja</h1>
        <p class="text-sm text-gray-500">Aturan ini akan digunakan sebagai acuan perhitungan keterlambatan TPP.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ route('setting.update') }}" method="POST" class="p-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div class="bg-blue-50 p-6 rounded-lg border border-blue-100">
                    <div class="flex items-center mb-4">
                        <div class="p-2 bg-blue-500 rounded text-white mr-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Jam Masuk (Baku)</h3>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Absensi yang melebihi jam ini akan dihitung sebagai keterlambatan.</p>
                    
                    <label class="block text-sm font-medium text-gray-700 mb-1">Set Jam Masuk</label>
                    <input type="time" name="jam_masuk" value="{{ $jamMasuk }}" class="block w-full text-2xl font-bold text-center border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary p-3">
                </div>

                <div class="bg-orange-50 p-6 rounded-lg border border-orange-100">
                    <div class="flex items-center mb-4">
                        <div class="p-2 bg-orange-500 rounded text-white mr-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Jam Pulang (Baku)</h3>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Absensi sebelum jam ini akan dihitung sebagai Pulang Cepat.</p>
                    
                    <label class="block text-sm font-medium text-gray-700 mb-1">Set Jam Pulang</label>
                    <input type="time" name="jam_pulang" value="{{ $jamPulang }}" class="block w-full text-2xl font-bold text-center border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary p-3">
                </div>
            </div>

            <div class="border-t pt-6 text-right">
                <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded-lg font-bold hover:bg-black transition shadow-lg">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection