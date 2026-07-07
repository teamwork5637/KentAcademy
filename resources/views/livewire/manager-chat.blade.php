<div class="card" wire:poll.3s>

    <div id="manager-chat"
         style="
            max-height:450px;
            overflow-y:auto;
            padding:10px;
            margin-bottom:15px;
            scroll-behavior:smooth;
         ">

        @foreach($messages as $msg)

            <div style="margin-bottom:12px; text-align:{{ $msg->is_manager ? 'right' : 'left' }};">

                <div style="
                    display:inline-block;
                    max-width:75%;
                    padding:10px 14px;
                    border-radius:12px;
                    background:{{ $msg->is_manager ? '#2563eb' : '#f3f4f6' }};
                    color:{{ $msg->is_manager ? '#fff' : '#111' }};
                ">

                    {{ $msg->message }}

                    <br>

                    <small style="opacity:.7">
                        {{ $msg->created_at->format('d.m.Y H:i') }}
                    </small>

                </div>

            </div>

        @endforeach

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
                border-radius:8px;
                padding:10px;
            "
        ></textarea>

        <button
            type="submit"
            style="
                margin-top:10px;
                background:#2563eb;
                color:white;
                border:none;
                border-radius:8px;
                padding:10px 20px;
                cursor:pointer;
            ">
            Отправить
        </button>

    </form>

</div>

<script>
document.addEventListener('livewire:initialized', () => {

    Livewire.on('message-sent', () => {

        const chat = document.getElementById('manager-chat');

        if(chat){
            chat.scrollTop = chat.scrollHeight;
        }

    });

});
</script>