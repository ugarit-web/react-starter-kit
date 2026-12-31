<?php

use Heritage\Support\Facades\Route;
use Ugarit\Artifacts\Identity\Http\Controllers\Actor\Capabilities\ActorController as ActorCapabilitiesController;
use Ugarit\Artifacts\Identity\Http\Controllers\Actor\Capabilities\ActorTranslationController as ActorTranslationCapabilitiesController;
use Ugarit\Artifacts\Identity\Http\Controllers\Actor\Features\ActorController as ActorFeaturesController;
use Ugarit\Artifacts\Identity\Http\Controllers\Artifact\ArtifactController;
use Ugarit\Artifacts\Identity\Http\Controllers\Entity\Capabilities\EntityController as EntityCapabilitiesController;

Route::middleware(['web', 'auth'])->prefix('panel/artifact/identity')->group(function () {
    Route::get('/', [ArtifactController::class, 'show'])->name('identity.artifact.show');

    Route::resource('entity', EntityCapabilitiesController::class);

    Route::resource('actor', ActorCapabilitiesController::class);

    Route::resource('actor-feature', ActorFeaturesController::class)->only(['store', 'update'])->parameters(['actor-feature' => 'actor']);

    Route::resource('{actor}/actor-translation', ActorTranslationCapabilitiesController::class)->only(['store', 'update', 'destroy'])->scoped(['actor_translation' => 'id']);
});
