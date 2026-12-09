<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});

Broadcast::channel('tenant.{tenantUuid}', function (User $user, string $tenantUuid) {
    $user->loadMissing('tenant');

    return $user->tenant?->uuid === $tenantUuid;
});

Broadcast::channel('presence-tenant.{tenantUuid}', function (User $user, string $tenantUuid) {
    $user->loadMissing('tenant');

    if ($user->tenant?->uuid !== $tenantUuid) {
        return false;
    }

    return ['id' => $user->uuid, 'name' => $user->name];
});