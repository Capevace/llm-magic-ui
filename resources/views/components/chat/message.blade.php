@props([
    /** @var \Mateffy\Magic\Chat\Messages\Message $message */
    'message',

    'streaming' => false,
    'isSecondLast' => false,
    'isCurrent' => false,
    'plain' => false,
])

<?php
$bubble = $plain ? 'llm-magic::chat.plain-bubble' : 'llm-magic::chat.bubble';
?>

@switch ($message::class)
	@case(\Mateffy\Magic\Chat\Messages\TextMessage::class)
		<x-dynamic-component :component="$bubble" @class(['mb-8 mt-2 max-w-lg w-fit prose dark:prose-invert'])>
			<div class="prose dark:prose-invert w-full bg-transparent text-inherit font-sans">{{ \Filament\Support\Markdown::block(trim($message->text())) }}</div>
		</x-dynamic-component>
		@break
	@case(\Mateffy\Magic\Chat\Messages\ToolCallMessage::class)
		<x-dynamic-component :component="$bubble" @class(['mb-8 mt-2 max-w-lg w-fit prose dark:prose-invert'])>
			<div class="whitespace-pre-wrap w-full bg-transparent text-inherit font-sans">{{ \Filament\Support\Markdown::block(trim($message->text())) }}</div>
		</x-dynamic-component>
		@break
	@case(\Mateffy\Magic\Chat\Messages\ToolResultMessage::class)
		<x-dynamic-component :component="$bubble" @class(['mb-8 mt-2 max-w-lg w-fit prose dark:prose-invert'])>
			<div class="whitespace-pre-wrap w-full bg-transparent text-inherit font-sans">{{ \Filament\Support\Markdown::block(trim($message->text())) }}</div>
		</x-dynamic-component>
		@break

	@case(\Mateffy\Magic\Chat\Messages\Step::class)
		<x-dynamic-component
				:component="$bubble"
				class="mb-8 mt-2 max-w-lg w-fit"
		>
			@foreach ($message->content as $content)
				@if ($content instanceof \Mateffy\Magic\Chat\Messages\Step\Image)
					<img
							src="data:image/png;base64,{{ $content->imageBase64 }}"
							alt="Image"
							class="w-full aspect-video object-cover"
					/>
				@elseif ($content instanceof \Mateffy\Magic\Chat\Messages\Step\Text)
					<p class="whitespace-pre-wrap w-full bg-transparent text-inherit">{{ $content->text }}</p>
				@endif
			@endforeach
		</x-dynamic-component>
		@break
	@default
		<x-dynamic-component
			:component="$bubble"
			class="flex-1 mb-8 mt-2"
		>
			Unknown message type: {{ $message::class }}
		</x-dynamic-component>
@endswitch
