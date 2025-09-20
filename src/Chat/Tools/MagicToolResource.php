<?php

namespace Mateffy\Magic\Chat\Tools;

use Illuminate\Support\Collection;

trait MagicToolResource
{
	public static function getGlobalSearchResultsAsModels(string $search): Collection
	{
		$query = static::getGlobalSearchEloquentQuery();

		static::applyGlobalSearchAttributeConstraints($query, $search);

		static::modifyGlobalSearchQuery($query, $search);

		return $query
			->limit(static::getGlobalSearchResultsLimit())
			->get();
	}
}