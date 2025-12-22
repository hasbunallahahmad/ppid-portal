<x-filament-panels::page>
    <div class="grid grid-cols-1 lg:grid-cols-2 items-start gap-4 mb-6">

        <div class="flex justify-end">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

                <div class="bg-white rounded-lg shadow p-4 w-40">
                    <div class="text-sm text-gray-500">Total Log</div>
                    <div class="text-2xl font-bold">
                        {{ \App\Models\ActivityLog::count() }}
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-4 w-40">
                    <div class="text-sm text-gray-500">Hari Ini</div>
                    <div class="text-2xl font-bold text-green-600">
                        {{ \App\Models\ActivityLog::whereDate('created_at', today())->count() }}
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-4 w-40">
                    <div class="text-sm text-gray-500">7 Hari</div>
                    <div class="text-2xl font-bold text-blue-600">
                        {{ \App\Models\ActivityLog::where('created_at', '>=', now()->subDays(7))->count() }}
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-4 w-40">
                    <div class="text-sm text-gray-500">User Aktif</div>
                    <div class="text-2xl font-bold text-purple-600">
                        {{ \App\Models\ActivityLog::distinct('causer_id')->count('causer_id') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <h2 class="text-lg font-semibold text-gray-800">
                Daftar Aktivitas
            </h2>
        </div>

        {{ $this->table }}
    </div>

</x-filament-panels::page>
