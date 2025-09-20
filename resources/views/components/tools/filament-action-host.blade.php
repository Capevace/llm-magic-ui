<div>
	@if ($this->getActionRecord() === null && $this->actionClassname !== Filament\Actions\CreateAction::class)
		<p>No record</p>
	@else

		<form wire:submit.prevent="callMountedAction" style="margin-left: -30%; margin-right: -30%;">
			@php
				$action = $this->getMountedAction();

			@endphp

			@if ($action)
				{{ $action->getModalHeading() }}
				{{ $action->getModalDescription() }}
				{{ $action->getModalContent() }}

				@if (count(($infolist = $action->getInfolist())?->getComponents() ?? []))
					{{ $infolist }}
				@elseif ($this->mountedActionHasForm(mountedAction: $action))
					{{ $this->getMountedActionForm(mountedAction: $action) }}
				@endif

				{{ $action->getModalContentFooter() }}

				<x-filament::actions :actions="$action->getVisibleModalFooterActions()" class="mt-10" />
			@endif
		</form>
	@endif

</div>