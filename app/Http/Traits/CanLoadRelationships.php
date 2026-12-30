<?php

namespace App\Http\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

trait CanLoadRelationships
{
  /**
   * Load relations requested by `include` from the supplied list.
   *
   * The optional list overrides the controller's `$relations` property.
   *
   * @param array<int, string>|null $relations
   */
  public function loadRelationships(
    Model|QueryBuilder|EloquentBuilder|HasMany $for,
    ?array $relations = null
  ): Model|QueryBuilder|EloquentBuilder|HasMany {
    $relations = $relations ?? $this->relations ?? [];

    foreach ($relations as $relation) {
      $for->when(
        $this->shouldIncludeRelation($relation),
        fn($q) => $for instanceof Model ? $for->load($relation) : $q->with($relation)
      );
    }

    return $for;
  }

  /**
   * Check whether the exact relation name is listed in the comma-separated include query parameter.
   */
  protected function shouldIncludeRelation(string $relation): bool
  {
    $include = request()->query('include');

    if (!$include) {
      return false;
    }

    $relations = array_map('trim', explode(',', $include));

    return in_array($relation, $relations);
  }
}
