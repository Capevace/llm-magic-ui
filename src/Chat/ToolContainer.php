<?php

namespace Mateffy\Magic\Chat;

use Mateffy\Magic\Chat\Widgets\Basic\ToolWidget;
use Mateffy\Magic\Tools\InvokableTool;

interface ToolContainer
{
    public function getName(): string;
    public function getInvokableTool(): InvokableTool;
    public function getToolWidget(): ToolWidget;
}
