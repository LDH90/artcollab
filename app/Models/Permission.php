<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

/**
 * Permission model - extends Spatie's for compatibility with both custom code and policies
 */
class Permission extends SpatiePermission 
{
    // Inherits everything from Spatie's Permission model
}