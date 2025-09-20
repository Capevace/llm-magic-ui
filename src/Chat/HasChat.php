<?php

namespace Mateffy\Magic\Chat;

use Mateffy\Magic\Chat\Messages\Message;
use Mateffy\Magic\Chat\Widgets\Basic\ToolWidget;

interface HasChat
{
    public static function renderChatMessage(Message $message): string|ToolWidget|null;
}
