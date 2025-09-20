<?php

namespace Mateffy\Magic\Chat\Widgets\Basic;

use Closure;
use Illuminate\Support\Js;
use Mateffy\Magic\Tools\InvokableTool;
use Mateffy\Magic\Chat\Messages\ToolCallMessage;
use Mateffy\Magic\Chat\Messages\ToolResultMessage;
use Throwable;

abstract class ToolWidget
{
    /**
     * @throws Throwable
     */
    abstract public function render(InvokableTool $tool, ToolCallMessage $invocation, ?ToolResultMessage $output = null): string;

    public function interrupts(): bool
    {
        return false;
    }
}
