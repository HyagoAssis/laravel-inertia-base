<?php

namespace App\Models\Concerns;

use App\Models\User;
use App\Tenancy\CurrentTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToUser
{
    protected static function bootBelongsToUser(): void
    {
        static::addGlobalScope('user', function (Builder $query): void {
            $tenant = app(CurrentTenant::class);

            if ($tenant->check()) {
                $query->where($query->getModel()->getTable().'.user_id', $tenant->id());
            }
        });

        static::creating(function (Model $model): void {
            $tenant = app(CurrentTenant::class);

            if ($tenant->check() && ! $model->user_id) {
                $model->user_id = $tenant->id();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
