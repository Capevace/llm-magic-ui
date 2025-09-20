<?php

namespace Mateffy\Magic\Chat\Widgets\Basic;

use Closure;
use Mateffy\Magic\Chat\Widgets\Basic\ToolWidget;
use Mateffy\Magic\Tools\InvokableTool;
use Mateffy\Magic\Chat\Messages\ToolCallMessage;
use Mateffy\Magic\Chat\Messages\ToolResultMessage;
use Throwable;

class ClosureToolWidget extends ToolWidget
{
    public function __construct(
        /** @var Closure(InvokableTool, ToolCallMessage, ?ToolResultMessage): string $render */
        public Closure $render,
    ) {}

    /**
     * @throws Throwable
     */
    public function render(InvokableTool $tool, ToolCallMessage $invocation, ?ToolResultMessage $output = null): string
    {
        $rendered_output = app()->call($this->render, ['tool' => $tool, 'invocation' => $invocation, 'output' => $output]) ?? '';

		if ($rendered_output instanceof ToolWidget) {
			return $rendered_output->render($tool, $invocation, $output);
		}

		return $rendered_output;
    }

    /**
     * @param Closure(InvokableTool, ToolCallMessage, ?ToolResultMessage): string $render
     */
    public static function make(Closure $render): ClosureToolWidget
    {
        return app(ClosureToolWidget::class, ['render' => $render]);
    }
}
