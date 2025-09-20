<?php

namespace Mateffy\Magic\Chat\Widgets\Basic;

use Closure;
use Illuminate\Support\Facades\Blade;
use Mateffy\Magic\Chat\Widgets\Basic\ToolWidget;
use Mateffy\Magic\Tools\InvokableTool;
use Mateffy\Magic\Chat\Messages\ToolCallMessage;
use Mateffy\Magic\Chat\Messages\ToolResultMessage;


class LivewireToolWidget extends ToolWidget
{
    public function __construct(
        public Closure $name,
        public Closure $props
    ) {}

    public function render(InvokableTool $tool, ToolCallMessage $invocation, ?ToolResultMessage $output = null): string
    {;
        return Blade::render(<<<'BLADE'
            @livewire($name, $props)
        BLADE, [
            'name' => app()->call($this->name, [
                'tool' => $tool,
				'call' => $invocation->call,
                'invocation' => $invocation,
                'output' => $output,
				'data' => $output?->data() ?? $invocation->data(),
            ]),
            'props' => app()->call($this->props, [
                'tool' => $tool,
				'call' => $invocation->call,
                'invocation' => $invocation,
                'output' => $output,
				'data' => $output?->data() ?? $invocation->data(),
            ]),
        ]);
    }

    public static function make(Closure|string $name, Closure|array $props = []): LivewireToolWidget
    {
        if (is_string($name)) {
            $name = fn () => $name;
        }

        if (is_array($props)) {
            $props = fn () => $props;
        }

        return app(LivewireToolWidget::class, ['name' => $name, 'props' => $props]);
    }
}
