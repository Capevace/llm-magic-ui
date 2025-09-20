<?php

namespace Mateffy\Magic\Chat;

use Closure;
use Mateffy\Magic\Chat\Tools\Concerns\HasDetailedView;
use Mateffy\Magic\Chat\Widgets\Basic\ClosureToolWidget;
use Mateffy\Magic\Chat\Widgets\Basic\ToolWidget;
use Mateffy\Magic\Chat\Widgets\Prebuilt\LoadingToolWidget;
use Mateffy\Magic\Tools\InvokableTool;
use Mateffy\Magic\Tools\MagicTool;
use Mateffy\Magic\Tools\ToolProcessor;
use ReflectionException;

class Tool extends BaseToolContainer
{
    use HasDetailedView;

	protected Closure|array|null $schema = null;
    protected ?Closure $callback = null;
	protected Closure|InvokableTool|null $tool = null;
    protected ToolWidget $widget;
	protected bool $debug = false;

    protected function setUp(): void
    {
        $this
            ->widget(LoadingToolWidget::make(variant: fn () => $this->isUsingDetailedView() ? 'detailed' : 'simple'));
    }

	/**
	 * @throws ReflectionException
	 */
	public function getInvokableTool(): InvokableTool
	{
		/**
		 * @var InvokableTool $tool
		 */
		if ($tool = $this->evaluate($this->tool)) {
			return $tool;
		}

		$schema = $this->evaluate($this->schema);

		if (!$schema) {
			$processed = app(ToolProcessor::class)->processFunctionTool($this->name, $this->callback);
			$schema = $processed->schema();
		}

		return new MagicTool(
			name: $this->name,
			schema: $this->schema,
			callback: $this->callback,
		);
	}

    /**
     * @throws ReflectionException
     */
    public function callback(Closure $fn): static
    {
		$this->callback = $fn;

        return $this;
    }

    public function widget(Closure|ToolWidget $widget): static
    {
        if ($widget instanceof ToolWidget) {
            $this->widget = $widget;
        } else {
            $this->widget = ClosureToolWidget::make($widget);
        }

        return $this;
    }

	/**
	 * @example
	 * 	Tool::make('my_tool')
	 * 		->parameters([
	 * 			'foo' => [
	 * 				'type' => 'string',
	 * 				'description' => 'The foo parameter.',
	 * 			],
	 * 			'bar' => [
	 * 				'type' => 'string',
	 * 				'description' => 'The bar parameter.',
	 * 			],
	 * 		])
	 */
	public function parameters(Closure|array $schema): static
	{
		return $this
			->schema(function () use ($schema) {
				$properties = $this->evaluate($schema);

				return [
					'type' => 'object',
					'properties' => $properties,
					'required' => array_keys($properties),
				];
			});
	}

	public function schema(Closure|array $schema): static
	{
		$this->schema = $schema;

		return $this;
	}

	public function debug(bool $debug = true): static
	{
		$this->debug = $debug;

		return $this;
	}

    public function getToolWidget(): ToolWidget
    {
		if ($this->debug) {
			return LoadingToolWidget::make();
		}

        return $this->widget;
    }
}
