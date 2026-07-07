<div wire:poll.3s="refreshChat" class="grid grid-cols-3 gap-4">

    {{-- Левая колонка --}}
<div class="bg-white rounded-xl shadow">

    <div class="p-4 border-b font-bold text-lg">
        Conversations
    </div>

    <div class="p-3 border-b">
        <input
            type="text"
            wire:model.live="search"
            placeholder="Поиск студента..."
            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
        >
    </div>

    @forelse($students as $student)

        @php
            $last = $student->studentMessages->sortByDesc('created_at')->first();
        @endphp

        <a
            href="{{ \App\Filament\Resources\StudentResource::getUrl('edit', ['record' => $student]) }}"
            class="block border-b hover:bg-gray-50 transition"
        >

            <div class="p-4">

                <div class="flex justify-between items-start">

                    <div class="flex-1 min-w-0">

                        <div class="font-semibold text-gray-900 truncate">
                            {{ $student->full_name }}
                        </div>

                        @if($last)
                            <div class="text-sm text-gray-500 truncate mt-1">
                                {{ $last->message }}
                            </div>
                        @endif

                    </div>

                    <div class="ml-4 flex flex-col items-end">

                        @if($last)
                            <span class="text-xs text-gray-400">
                                {{ $last->created_at->format('H:i') }}
                            </span>
                        @endif

                        @if($student->unread_count > 0)

                            <span
                                style="
                                    margin-top:8px;
                                    background:#22c55e;
                                    color:white;
                                    min-width:22px;
                                    height:22px;
                                    border-radius:9999px;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    font-size:11px;
                                    font-weight:bold;
                                    padding:0 6px;
                                "
                            >
                                {{ $student->unread_count }}
                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </a>

    @empty

        <div class="p-6 text-center text-gray-500">
            Нет новых сообщений
        </div>

    @endforelse

</div>

    {{-- Правая часть --}}
    <div class="col-span-2 bg-white rounded-xl shadow flex items-center justify-center">

    <div class="text-center p-10">

        <div class="text-2xl mb-2">
            💬
        </div>

        <h2 class="text-lg font-semibold">
            Выберите диалог
        </h2>

        <p class="text-gray-500 mt-2">
            Нажмите на студента слева, чтобы открыть его карточку и продолжить общение.
        </p>

    </div>

</div>

</div>

<script>
document.addEventListener('livewire:init', () => {

    function scrollChat() {
        const box = document.getElementById('chat-box');

        if (box) {
            box.scrollTop = box.scrollHeight;
        }
    }

    Livewire.hook('morph.updated', () => {
        scrollChat();
    });

    scrollChat();
});
</script>