<?php

namespace Mateffy\Magic\Chat\Livewire;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Resource;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Locked;
use Livewire\Component;

class FilamentTableHost extends Component implements HasForms, HasTable
{
    use InteractsWithForms, InteractsWithTable;

	#[Locked]
	/** @var null|class-string<Resource> $resource */
    public string $resource;

	#[Locked]
	/** @var string[]|null $ids */
    public ?array $ids = null;

	public function table(Table $table): Table
	{
		return $this->resource::table($table)
			->query(fn () => $this->resource::getModel()::query()
				->when($this->ids !== null, fn ($query) => $query->whereIn('id', $this->ids))
			);
	}

	public function render()
	{
		return view('llm-magic::components.tools.filament-table-host');
	}

	protected function configureTableAction(Tables\Actions\Action $action): void
    {
        match (true) {
            $action instanceof Tables\Actions\CreateAction => $this->configureCreateAction($action),
            $action instanceof Tables\Actions\DeleteAction => $this->configureDeleteAction($action),
            $action instanceof Tables\Actions\EditAction => $this->configureEditAction($action),
            $action instanceof Tables\Actions\ForceDeleteAction => $this->configureForceDeleteAction($action),
            $action instanceof Tables\Actions\ReplicateAction => $this->configureReplicateAction($action),
            $action instanceof Tables\Actions\RestoreAction => $this->configureRestoreAction($action),
            $action instanceof Tables\Actions\ViewAction => $this->configureViewAction($action),
            default => null,
        };
    }

    protected function configureDeleteAction(Tables\Actions\DeleteAction $action): void
    {
        $action
            ->authorize(fn (Model $record): bool => $this->resource::canDelete($record));
    }

    protected function configureEditAction(Tables\Actions\EditAction $action): void
    {
        $action
            ->authorize(fn (Model $record): bool => $this->resource::canEdit($record))
            ->form(fn (Form $form): Form => $this->resource::form($form->columns(2)));

//        if ($this->resource::hasPage('edit')) {
//            $action->url(fn (Model $record): string => $this->resource::getUrl('edit', ['record' => $record]));
//        }
    }

    protected function configureForceDeleteAction(Tables\Actions\ForceDeleteAction $action): void
    {
        $action
            ->authorize(fn (Model $record): bool => $this->resource::canForceDelete($record));
    }

    protected function configureReplicateAction(Tables\Actions\ReplicateAction $action): void
    {
        $action
            ->authorize(fn (Model $record): bool => $this->resource::canReplicate($record));
    }

    protected function configureRestoreAction(Tables\Actions\RestoreAction $action): void
    {
        $action
            ->authorize(fn (Model $record): bool => $this->resource::canRestore($record));
    }

    protected function configureViewAction(Tables\Actions\ViewAction $action): void
    {
        $resource = $this->resource;

        $action
            ->authorize(fn (Model $record): bool => $resource::canView($record))
            ->infolist(fn (Infolist $infolist): Infolist => $resource::infolist($infolist->columns(2)))
            ->form(fn (Form $form): Form => $resource::form($form->columns(2)));

//        if ($resource::hasPage('view')) {
//            $action->url(fn (Model $record): string => $resource::getUrl('view', ['record' => $record]));
//        }
    }
}
