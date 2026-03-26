<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ProductInbound;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ProductInboundPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProductInbound');
    }

    public function view(AuthUser $authUser, ProductInbound $product): bool
    {
        return $authUser->can('View:ProductInbound');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProductInbound');
    }

    public function update(AuthUser $authUser, ProductInbound $product): bool
    {
        return $authUser->can('Update:ProductInbound');
    }

    public function delete(AuthUser $authUser, ProductInbound $product): bool
    {
        return $authUser->can('Delete:ProductInbound');
    }

    public function restore(AuthUser $authUser, ProductInbound $product): bool
    {
        return $authUser->can('Restore:ProductInbound');
    }

    public function forceDelete(AuthUser $authUser, ProductInbound $product): bool
    {
        return $authUser->can('ForceDelete:ProductInbound');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProductInbound');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProductInbound');
    }

    public function replicate(AuthUser $authUser, ProductInbound $product): bool
    {
        return $authUser->can('Replicate:ProductInbound');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProductInbound');
    }
}
