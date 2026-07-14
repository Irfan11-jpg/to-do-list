<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-800 leading-tight">
            {{ __('Workspace Tugas Anda') }}
        </h2>
    </x-slot>

    <!-- Panggil Chart.js via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-12 bg-stone-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Ringkasan Progres & Diagram -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card Progres Angka -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <h3 class="text-stone-500 text-sm font-medium uppercase tracking-wider">Total Kemajuan</h3>
                        <p class="text-4xl font-bold text-stone-800 mt-2">{{ $progressPercentage }}%</p>
                    </div>
                    <div class="w-full bg-stone-100 rounded-full h-3 mt-4 overflow-hidden">
                        <div class="bg-amber-600 h-3 rounded-full transition-all duration-500" style="width: {{ $progressPercentage }}%"></div>
                    </div>
                    <p class="text-xs text-stone-400 mt-2">{{ $completed }} dari {{ $total }} tugas selesai</p>
                </div>

                <!-- Diagram Lingkaran Status Tugas (Chart.js) -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm md:col-span-2 flex flex-col sm:flex-row items-center justify-around">
                    <div class="w-40 h-40">
                        <canvas id="statusChart"></canvas>
                    </div>
                    <div class="space-y-2 mt-4 sm:mt-0">
                        <div class="flex items-center space-x-2">
                            <span class="w-3 h-3 rounded-full bg-stone-400 inline-block"></span>
                            <span class="text-sm text-stone-600">Belum Mulai: <strong>{{ $pending }}</strong></span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                            <span class="text-sm text-stone-600">Sedang Dikerjakan: <strong>{{ $inProgress }}</strong></span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="w-3 h-3 rounded-full bg-emerald-600 inline-block"></span>
                            <span class="text-sm text-stone-600">Selesai: <strong>{{ $completed }}</strong></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulir Tambah Tugas & Daftar Tugas -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- Sisi Kiri: Form Buat Tugas Baru -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-medium text-stone-800">Tambah Tugas Baru</h3>
                    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-stone-600">Judul</label>
                            <input type="text" name="title" required class="mt-1 block w-full rounded-xl border-stone-300 bg-stone-50 text-stone-800 focus:border-amber-500 focus:ring-amber-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-600">Deskripsi (Opsional)</label>
                            <textarea name="description" rows="3" class="mt-1 block w-full rounded-xl border-stone-300 bg-stone-50 text-stone-800 focus:border-amber-500 focus:ring-amber-500 text-sm"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-stone-800 hover:bg-stone-700 text-white font-medium py-2.5 px-4 rounded-xl transition duration-150 text-sm shadow-sm">
                            Simpan Tugas
                        </button>
                    </form>
                </div>

                <!-- Sisi Kanan: List Konten CRUD -->
                <div class="lg:col-span-2 space-y-4">
                    <h3 class="text-lg font-medium text-stone-800">Daftar Tugas Anda</h3>
                    
                    @if($tasks->isEmpty())
                        <div class="bg-white p-8 rounded-2xl border border-stone-200 text-center text-stone-400">
                            Belum ada tugas. Mulai harimu dengan menambahkan tugas baru di samping!
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($tasks as $task)
                                <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4 transition-all hover:border-stone-300">
                                    
                                    <!-- Detail Informasi Tugas -->
                                    <div class="space-y-1 flex-1">
                                        <div class="flex items-center space-x-2">
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                {{ $task->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : ($task->status === 'in_progress' ? 'bg-amber-50 text-amber-700' : 'bg-stone-100 text-stone-600') }}">
                                                {{ $task->status === 'completed' ? 'Selesai' : ($task->status === 'in_progress' ? 'Sedang Dikerjakan' : 'Belum Mulai') }}
                                            </span>
                                            <h4 class="text-base font-semibold text-stone-800 {{ $task->status === 'completed' ? 'line-through text-stone-400' : '' }}">
                                                {{ $task->title }}
                                            </h4>
                                        </div>
                                        @if($task->description)
                                            <p class="text-sm text-stone-500">{{ $task->description }}</p>
                                        @endif
                                    </div>

                                    <!-- Form Aksi CRUD (Update Status & Hapus) -->
                                    <div class="flex items-center space-x-2 self-end md:self-center">
                                        <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="flex items-center space-x-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="title" value="{{ $task->title }}">
                                            <input type="hidden" name="description" value="{{ $task->description }}">
                                            
                                            <select name="status" onchange="this.form.submit()" class="rounded-xl border-stone-300 bg-stone-50 text-xs text-stone-700 focus:border-amber-500 focus:ring-amber-500 py-1.5 pl-3 pr-8">
                                                <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Belum Mulai</option>
                                                <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>Dikerjakan</option>
                                                <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                            </select>
                                        </form>

                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-xl text-stone-400 hover:text-red-600 hover:bg-red-50 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- Script Inisialisasi Chart.js -->
    <script>
        const ctx = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Belum Mulai', 'Sedang Dikerjakan', 'Selesai'],
                datasets: [{
                    data: [{{ $pending }}, {{ $inProgress }}, {{ $completed }}],
                    backgroundColor: ['#a8a29e', '#d97706', '#059669'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '75%'
            }
        });
    </script>
</x-app-layout>