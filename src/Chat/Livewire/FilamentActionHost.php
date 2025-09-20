<?php

namespace Mateffy\Magic\Chat\Livewire;

use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Locked;
use Livewire\Component;

class FilamentActionHost extends Component implements HasForms, HasActions
{
    use InteractsWithForms, InteractsWithActions;

    #[Locked]
    public string $actionClassname;

	#[Locked]
	/** @var null|class-string<Resource> $resource */
    public ?string $resource = null;

	#[Locked]
    public ?string $recordMorphClass = null;

	#[Locked]
    public ?string $recordMorphId = null;

	#[Locked]
    public ?string $toolCallId = null;

	protected function makeDynamicAction(string $name): Action
	{
		// Find out if actionClassname is a subclass of Action
		if (!is_subclass_of($this->actionClassname, Action::class)) {
			throw new \InvalidArgumentException("The actionClassname '{$this->actionClassname}' must be a subclass of " . Action::class);
		}

		$action = $this->actionClassname::make($name);

		if ($this->resource) {
			$action = match ($this->actionClassname) {
				EditAction::class, CreateAction::class => $action
					->infolist(fn (Infolist $infolist) => $this->resource::infolist($infolist))
					->form(fn (Form $form) => $this->resource::form($form)
						->live()
						->operation(match ($this->actionClassname) {
							EditAction::class => 'update',
							CreateAction::class => 'create',
							default => null,
						})
					)
					->after(fn (Model $record) => $this->dispatch('replaceToolOutput', id: $this->toolCallId, output:
						[
							'message' => "Action '{$action->getLabel()}' executed successfully.",
							'created_record_id' => $record->getKey(),
							'changed' => $record->getDirty(),
							'data' => $record->toArray(),
						]
					)),
				default => $action,
			};
		}

		return $action
			->modelLabel(fn () => $this->resource::getModelLabel())
			->pluralModelLabel(fn () => $this->resource::getModelLabel())
			->model($this->resource::getModel())
			->record(fn () => $this->getActionRecord());
    }

	public function getActionRecord(): ?Model
	{
		return $this->recordMorphClass && $this->recordMorphId && is_subclass_of($this->recordMorphClass, Model::class)
			? $this->recordMorphClass::find($this->recordMorphId)
			: null;
	}

	public function mount()
	{
		if ($this->getActionRecord() === null && $this->actionClassname !== CreateAction::class) {
			return;
		}

		$this->cacheAction($this->dynamicAction);
		$this->mountAction('dynamic');
	}

	public function dynamicAction(): Action
	{
		return $this->makeDynamicAction('dynamic');
	}

	public function render()
	{
		return view('llm-magic::components.tools.filament-action-host');
	}
}
