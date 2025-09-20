<?php

namespace Mateffy\Magic\Chat\Tools\Filament;

use Filament\Resources\Pages\ViewRecord;
use Mateffy\Magic\Chat\FilamentSchema;
use Mateffy\Magic\Chat\Messages\ToolCall;
use Mateffy\Magic\Chat\Tool;
use Mateffy\Magic\Chat\Widgets\Basic\LivewireToolWidget;
use Mateffy\Magic\Tools\Prebuilt\Eloquent\EloquentTool;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;

class FilamentTool
{
	public function __construct(
		/**
		 * @var class-string<\Filament\Resources\Resource>
		 */
		public string $resource,
	)
	{
	}

	protected function getModelName()
	{
		return str($this->resource::getModel())
			->afterLast('\\')
			->snake()
			->slug();
	}

	public function list(string $page)
	{
		$name = str($this->getModelName())->plural()->slug();

		return Tool::make("query_{$name}")
			->widget(LivewireToolWidget::make(
				name: $page
			))
			->schema([
				'type' => 'object',
				'properties' => [
					'search' => [
						'type' => 'string',
						'description' => 'Search for saved extractors',
					],
//					'limit' => [
//						'type' => 'integer',
//						'description' => 'Limit the number of results',
//					],
//					'offset' => [
//						'type' => 'integer',
//						'description' => 'Offset the results',
//					],
				],
				'required' => [
					'search',
				],
			])
			->callback(function (string $search) {
				return [
					'success' => true,
					'status' => 'Successfully executed! These records are now visible to the user in table.',
//					'search' => $search,
//					'limit' => $limit,
//					'offset' => $offset,
					'records' => $this->resource::getModel()::query()->orderBy('updated_at', 'desc')->limit(10)->get()->toArray(),
				];
			});
	}

	public function create(string $page)
	{
		$name = $this->getModelName();

		return Tool::make("create_{$name}")
			->widget(LivewireToolWidget::make(
				name: $page,
				props: fn (array $data) => [
					'initial_data' => $data['initial_data'] ?? []
				]
			))
			->schema([
				'type' => 'object',
				'properties' => [
					'initial_data' => FilamentSchema::getDataSchemaFromResourceForm($this->resource),
				],
			])
			->callback(function (array $initial_data) use ($name) {
				return [
					'success' => true,
					'status' => "User is now shown a form to create a new {$name}, prefilled with your data.",
					'initial_data' => $initial_data,
				];
			});
	}

    public function view(string $page)
    {
        return Tool::make("view_{$this->getModelName()}")
            ->widget(LivewireToolWidget::make(
                name: $page,
                props: fn (array $data) => [
                    'record' => $data['record_id'] ?? null,
                ]
            ))
            ->schema([
                'type' => 'object',
                'properties' => [
                    'record_id' => [
                        'type' => 'string',
                        'description' => 'The ID of the record to view.',
                    ],
                ],
            ])
            ->callback(function (string $record_id) {
                return [
                    'success' => true,
                    'status' => "User is now shown a view of the record with ID {$record_id}.",
                    'record_id' => $record_id,
                ];
            });
    }

    public function edit(string $page)
    {
        return Tool::make("edit_{$this->getModelName()}")
            ->widget(LivewireToolWidget::make(
                name: $page,
                props: fn (array $data) => [
                    'record' => $data['record_id'] ?? null,
                ]
            ))
            ->schema([
                'type' => 'object',
                'properties' => [
                    'record_id' => [
                        'type' => 'string',
                        'description' => 'The ID of the record to edit.',
                    ],
                ],
            ])
            ->callback(function (string $record_id) {
                return [
                    'success' => true,
                    'status' => "User is now shown a form to edit the record with ID {$record_id}.",
                    'record_id' => $record_id,
                ];
            });
    }

	public static function crud(
		string $resource,
		string|bool $list = true,
        string|bool $view = true,
        string|bool $create = true,
        string|bool $edit = true,
	): array
	{
		if ($list === true) {
			$list = ListRecords::class;
		}

        if ($view === true) {
            $view = ViewRecord::class;
        }

		if ($create === true) {
			$create = CreateRecord::class;
		}

        if ($edit === true) {
            $edit = CreateRecord::class;
        }

		$tool = new static($resource);

		return array_filter([
			$list ? $tool->list($list) : null,
            $view ? $tool->view($view) : null,
			$create ? $tool->create($create) : null,
            $edit ? $tool->edit($edit) : null,
		]);
	}
}
