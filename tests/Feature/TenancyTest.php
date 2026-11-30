<?php

use App\Models\Concerns\BelongsToUser;
use App\Models\User;
use App\Tenancy\CurrentTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TenantNote extends Model
{
    use BelongsToUser;

    protected $table = 'tenant_notes';

    protected $guarded = [];
}

beforeEach(function () {
    Schema::create('tenant_notes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable();
        $table->timestamps();
    });
});

test('protected requests initialize the current tenant with the authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('profile.edit'))->assertOk();

    expect(app(CurrentTenant::class)->id())->toBe($user->id);
});

test('queries are scoped to the current tenant', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();
    $noteA = TenantNote::create(['user_id' => $userA->id]);
    TenantNote::create(['user_id' => $userB->id]);

    app(CurrentTenant::class)->set($userA);

    expect(TenantNote::pluck('id')->all())->toBe([$noteA->id]);
});

test('creating a model auto-fills user_id from the current tenant', function () {
    $user = User::factory()->create();

    app(CurrentTenant::class)->set($user);
    $note = TenantNote::create();

    expect($note->user_id)->toBe($user->id);
});

test('without a tenant the global scope does not filter', function () {
    TenantNote::create(['user_id' => User::factory()->create()->id]);
    TenantNote::create(['user_id' => User::factory()->create()->id]);

    expect(app(CurrentTenant::class)->check())->toBeFalse()
        ->and(TenantNote::count())->toBe(2);
});

test('runWithout suppresses the tenant even when authenticated', function () {
    $userA = User::factory()->create();
    TenantNote::create(['user_id' => $userA->id]);
    TenantNote::create(['user_id' => User::factory()->create()->id]);

    $this->actingAs($userA);
    app(CurrentTenant::class)->set($userA);

    $count = app(CurrentTenant::class)->runWithout(fn () => TenantNote::count());

    expect($count)->toBe(2);
});
