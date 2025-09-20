<?php

namespace Mateffy\Magic\Chat;

use Livewire\Livewire;
use Mateffy\Magic\Chat\Livewire\FakeLivewire;
use Mateffy\Magic\Chat\Widgets\Prebuilt\FilamentToolWidget;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Form;
use Filament\Forms\ComponentContainer;

class FilamentSchema
{
	public static function getDataSchemaFromResourceForm(string $resource): array
	{
		$component = Livewire::new(FakeLivewire::class);
		$component->resource = $resource;

		/** @var \Filament\Forms\Form $form **/
		$form = Form::make($component);
		$form = $component->form($form)
			->livewire($component);

		$container = ComponentContainer::make($component)
			->schema($form->getComponents())
			->model($resource::getModel())
			->statePath('data');

		$container->fill([]);

		[$schema, $required] = static::schemafy($container->getComponents());

		return [
			'type' => 'object',
			'properties' => $schema,
			'required' => $required
		];
	}

	/**
	 * @param array<Component> $components
	 * @return array{0: array, 1: array}
	 */
	public static function schemafy(array $components): array
	{
		$schema = [];
		$required = [];

		foreach ($components as $component) {
			/** @var Component $component */

			if (!method_exists($component, 'getName')) {
				[$merge_schema, $merge_required] = static::schemafy($component->getChildComponents());

				$schema = [
					...$schema,
					...$merge_schema
				];

				$required = [
					...$required,
					...$merge_required
				];

				continue;
			}

			$name = $component->getName();

			if ($component instanceof Field && $component->isRequired()) {
				$required[] = $name;
			}

			$schema[$name] = match ($component::class) {
				Grid::class, Section::class, Fieldset::class => [
					'type' => 'object',
					'properties' => $this->schemafy($component->getChildComponents())
				],
                DatePicker::class => [
                    'type' => 'string',
                    'format' => 'date',
                ],
                DateTimePicker::class => [
                    'type' => 'string',
                    'format' => 'date-time',
                ],
                TimePicker::class => [
                    'type' => 'string',
                    'format' => 'time',
                ],
				default => [
					'type' => 'string'
				]
			};
		}

		return [$schema, $required];
	}
}