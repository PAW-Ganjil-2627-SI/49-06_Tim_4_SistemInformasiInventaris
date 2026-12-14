<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VehicleAsset;

class VehicleAssetPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, VehicleAsset $vehicleAsset): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, VehicleAsset $vehicleAsset): bool
    {
        return true;
    }

    public function delete(User $user, VehicleAsset $vehicleAsset): bool
    {
        return strtolower(trim((string) $user->role)) === 'admin';
    }
}
