<div
    class="card"
    wire:poll.4s
    style="margin-top:20px;"
>

    <h3>💬 Сообщения</h3>

    <div
    id="chat-box"
    x-data
    x-init="
$nextTick(() => {
    $el.scrollTop = $el.scrollHeight
})
"
    style="
        max-height:420px;
        overflow-y:auto;
        margin-top:15px;
        margin-bottom:15px;
        scroll-behavior:smooth;
    "
>

        @forelse($messages as $msg)

            <div style="
                margin-bottom:12px;
                text-align:{{ $msg->is_manager ? 'left' : 'right' }};
            ">

                <div style="
                    display:inline-block;
                    padding:10px 14px;
                    border-radius:12px;
                    max-width:80%;
                    background:{{ $msg->is_manager ? '#f3f4f6' : '#2563eb' }};
                    color:{{ $msg->is_manager ? '#111827' : '#fff' }};
                ">

                    {{ $msg->message }}

                    <br>

                    <small style="opacity:.7">
                        {{ $msg->created_at->format('d.m.Y H:i') }}
                    </small>

                </div>

            </div>

        @empty

            <p style="color:#888">
                Пока сообщений нет.
            </p>

        @endforelse

    </div>

    <form wire:submit.prevent="send">

        <textarea
    wire:model.defer="message"
    wire:keydown.enter.prevent="send"
    wire:keydown.shift.enter.stop
            rows="3"
            placeholder="Введите сообщение..."
            style="
                width:100%;
                padding:10px;
                border-radius:8px;
            "
        ></textarea>

        @error('message')
            <div style="color:red;margin-top:5px;">
                {{ $message }}
            </div>
        @enderror

        <button
            type="submit"
            style="
                margin-top:10px;
                background:#2563eb;
                color:white;
                padding:10px 20px;
                border:none;
                border-radius:8px;
                cursor:pointer;
            "
        >
            Отправить
        </button>

    </form>

</div>