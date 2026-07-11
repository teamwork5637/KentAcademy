<x-filament-panels::page>

<div class="rounded-xl bg-white shadow p-6">

    <div class="flex items-center gap-5">

        <div class="w-20 h-20 rounded-full bg-primary-500 text-white flex items-center justify-center text-3xl font-bold">
            {{ strtoupper(substr($this->record->full_name,0,1)) }}
        </div>

        <div>

            <h1 class="text-3xl font-bold">
                {{ $this->record->full_name }}
            </h1>

            <p class="text-gray-500">
                {{ $this->record->country }}
            </p>

            <p>
                🎓 {{ $this->record->university }}
            </p>

            <p>
                📌 {{ $this->record->status }}
            </p>

        </div>

    </div>

</div>

</x-filament-panels::page>
