<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Chat') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Manage your profile and account settings') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>
    <!-- Chat Container -->
    <div class="flex h-screen">

        <!-- LEFT USER LIST -->
        <div class="w-1/4 bg-white border-r border-gray-200 flex flex-col">

            <div class="p-4 border-b font-semibold text-lg">
                Users
            </div>

            <div class="overflow-y-auto flex-1">

                <!-- User Item -->
                @foreach($users as $user)
                <div wire:click="selectUser({{ $user->id }})"
                    class="p-4 hover:bg-gray-100 cursor-pointer border-b {{ $selectedUser->id == $user->id ? 'bg-blue-50 font-semibold' : '' }}">
                    <div class="font-medium">{{ $user->name }}</div>
                    <div class="text-sm text-gray-500">{{ $user->email }}</div>
                </div>
                @endforeach
            </div>
        </div>


        <!-- RIGHT CHAT PANEL -->
        <div class="flex flex-col flex-1 bg-gray-50">

            <!-- Chat Header -->
            <div class="bg-white p-4 border-b">
                <div class="font-semibold text-lg">{{ $selectedUser->name }}</div>
                <div class="text-sm text-gray-500">{{ $selectedUser->email }}</div>
            </div>


            <!-- Messages Area -->
            <div class="flex-1 overflow-y-auto p-6 space-y-4">

                <!-- Right Message -->
                @foreach ($messages as $message)
                <div class="flex {{ $message->sender_id == auth()->user()->id ? ' justify-end' : 'justify-start' }}">
                    <div class="bg-blue-600 px-4 py-2 rounded-full shadow"
                        style="border: 1px solid #eadede; background-color: {{ $message->sender_id == auth()->user()->id ? '#e0eff7' : '#e0f7e0' }};">
                        {{ $message->message }}
                    </div>
                </div>
                @endforeach

            </div>
            @if ($selectedUser)
                <!-- Typing Indicator -->
                <div id="typing-indicator" class="px-4 pb-1 text-xs text-grey-400 italic">
                </div>
            @endif


            <!-- Message Input -->
            <form wire:submit="submit">
                <div class="p-4 bg-white border-t">
                    <div class="flex items-center gap-3">

                        <input wire:model.live="newMessage" type="text" placeholder="Type your message..."
                            class="flex-1 border rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                        <button type="submit" class="bg-blue-600 px-5 py-2 rounded-full hover:bg-blue-700"
                            style="border: 1px solid #6363f1;background: #c6c6fc;cursor: pointer;">
                            Send
                        </button>

                    </div>
                </div>
            </form>

        </div>

    </div>
</div>

<script>
    document.addEventListener('livewire:initialized',  ()=> {
    Livewire.on('userTyping',(event)=>{
        console.log(event);
        window.Echo.private(`chat.${event.selectedUserID}`).whisper('typing', {
            userID: event.userID,
            userName: event.userName
        });
    });

    window.Echo.private(`chat.{{ $loginID }}`).listenForWhisper('typing', (event) => {
        var t=document.getElementById('typing-indicator');
        t.innerText=`${event.userName} is typing...`;

        setTimeout(() => {
            t.innerText='';
        },2000)
    });
})

</script>
