@props([
    /** @var \Illuminate\Support\Collection $messages */
    'messages' => collect(),
])

<div {{ $attributes->class('flex flex-col w-full') }}>
    <div class="flex-1 overflow-y-auto">
        @if ($messages->isEmpty())
            <div class="w-full flex-1 max-w-2xl mx-auto">
                <x-filament-tables::empty-state
                    class="[&_.fi-ta-empty-state-icon]:text-primary-600"
                    icon="heroicon-o-chat-bubble-left-right"
                    heading="No messages yet"
                    description="Start by typing your message in the box below."
                />
            </div>
        @endif

        <x-llm-magic::chat.messages
            class="w-full py-10 px-4 sm:px-6 lg:px-8 flex-1 max-w-7xl mx-auto"
            :$messages
            wire:key="messages"
        />
    </div>

    <form
        x-ref="form"
        class="flex items-start gap-3 p-2"
        wire:submit.prevent="sendMessage"
    >
        <div class="flex-1">
            <x-filament::input
                wire:model="input"
                class="w-full"
                placeholder="No lettuce, tomato, or onion..."
                rows="auto"
                x-on:keydown.enter.prevent.stop="$refs.form.dispatchEvent(new Event('submit'))"
                x-on:keydown.shift.enter.prevent="$event.target.value += '\n'"
            />
        </div>

        <div class="overflow-hidden flex flex-col gap-1">
            <x-filament::button
                size="sm"
                variant="filled"
                type="submit"
                wire:target="sendMessage"
            >
                Send
            </x-filament::button>
            <x-filament::icon-button
                size="xs"
                icon="heroicon-o-trash"
                color="gray"
                wire:click="clear"
            >
                Clear
            </x-filament::icon-button>
        </div>
    </form>
</div>
