<?php

namespace Mateffy\Magic\Chat\Widgets\Basic;

use Illuminate\View\View;
use Mateffy\Magic\Chat\Messages\ToolCallMessage;
use Mateffy\Magic\Chat\Messages\ToolResultMessage;
use Mateffy\Magic\Chat\Widgets\Basic\ToolWidget;
use Mateffy\Magic\Tools\InvokableTool;
use Throwable;

class ViewToolWidget extends ToolWidget
{
    public function __construct(
        public string $view,
        public array $with = [],
    ) {}

    protected function prepare(InvokableTool $tool, ToolCallMessage $invocation, ?ToolResultMessage $output): View
    {
        return view($this->getView(), $this->with)
            ->with('tool', $tool)
            ->with('invocation', $invocation)
            ->with('output', $output);
    }

    protected function getView(): string
    {
        return $this->view;
    }

    /**
     * @throws Throwable
     */
    public function render(InvokableTool $tool, ToolCallMessage $invocation, ?ToolResultMessage $output = null): string
    {
        return $this->prepare($tool, $invocation, $output)->render() ?? '';
    }

    public static function view(string $view, array $with = []): ViewToolWidget
    {
        return app(ViewToolWidget::class, ['view' => $view, 'with' => $with]);
    }
}
