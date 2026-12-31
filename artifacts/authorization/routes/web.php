<?php

use Heritage\Support\Facades\Route;
use Ugarit\Artifacts\Authorization\Http\Controllers\Artifact\ArtifactController;
use Ugarit\Artifacts\Authorization\Http\Controllers\Role\Capabilities\RoleController as RoleCapabilitiesController;
use Ugarit\Artifacts\Authorization\Http\Controllers\Role\Features\RoleController as RoleFeaturesController;
use Ugarit\Artifacts\Authorization\Http\Controllers\Role\Capabilities\RoleTranslationController as RoleTranslationCapabilitiesController;
use Ugarit\Artifacts\Authorization\Http\Controllers\Permission\Capabilities\PermissionController as PermissionCapabilitiesController;
use Ugarit\Artifacts\Authorization\Http\Controllers\Permission\Features\PermissionController as PermissionFeaturesController;
use Ugarit\Artifacts\Authorization\Http\Controllers\Permission\Capabilities\PermissionTranslationController as PermissionTranslationCapabilitiesController;
use Ugarit\Artifacts\Authorization\Http\Controllers\RolePermission\Capabilities\RolePermissionController as RolePermissionCapabilitiesController;
use Ugarit\Artifacts\Authorization\Http\Controllers\ActorRole\Capabilities\ActorRoleController as ActorRoleCapabilitiesController;
use Ugarit\Artifacts\Authorization\Http\Controllers\ActorPermission\Capabilities\ActorPermissionController as ActorPermissionCapabilitiesController;

Route::middleware(['web', 'auth'])->prefix('panel/artifact/authorization')->group(function () {
    Route::get('/', [ArtifactController::class, 'show'])->name('authorization.artifact.show');

    Route::resource('role', RoleCapabilitiesController::class);

    Route::resource('role-feature', RoleFeaturesController::class)->only(['store', 'update'])->parameters(['role-feature' => 'role']);

    Route::resource('{role}/role-translation', RoleTranslationCapabilitiesController::class)->only(['store', 'update', 'destroy'])->scoped(['role_translation' => 'id']);

    Route::resource('permission', PermissionCapabilitiesController::class);

    Route::resource('permission-feature', PermissionFeaturesController::class)->only(['store', 'update'])->parameters(['permission-feature' => 'permission']);

    Route::resource('{permission}/permission-translation', PermissionTranslationCapabilitiesController::class)->only(['store', 'update', 'destroy'])->scoped(['permission_translation' => 'id']);

    Route::resource('role-permission', RolePermissionCapabilitiesController::class);

    Route::resource('actor-role', ActorRoleCapabilitiesController::class);

    Route::resource('actor-permission', ActorPermissionCapabilitiesController::class);
});
