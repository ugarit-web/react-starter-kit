<?php

use Heritage\Support\Facades\Route;
use Ugarit\Artifacts\Taxonomy\Http\Controllers\Artifact\ArtifactController;
use Ugarit\Artifacts\Taxonomy\Http\Controllers\Group\Capabilities\GroupController as GroupCapabilitiesController;
use Ugarit\Artifacts\Taxonomy\Http\Controllers\Group\Features\GroupController as GroupFeaturesController;
use Ugarit\Artifacts\Taxonomy\Http\Controllers\Group\Capabilities\GroupTranslationController as GroupTranslationCapabilitiesController;
use Ugarit\Artifacts\Taxonomy\Http\Controllers\Type\Capabilities\TypeController as TypeCapabilitiesController;
use Ugarit\Artifacts\Taxonomy\Http\Controllers\Type\Features\TypeController as TypeFeaturesController;
use Ugarit\Artifacts\Taxonomy\Http\Controllers\Type\Capabilities\TypeTranslationController as TypeTranslationCapabilitiesController;
use Ugarit\Artifacts\Taxonomy\Http\Controllers\Behavior\Capabilities\BehaviorController as BehaviorCapabilitiesController;
use Ugarit\Artifacts\Taxonomy\Http\Controllers\Classification\Capabilities\ClassificationController as ClassificationCapabilitiesController;

Route::middleware(['web', 'auth'])->prefix('panel/artifact/taxonomy')->group(function () {
    Route::get('/', [ArtifactController::class, 'show'])->name('taxonomy.artifact.show');

    Route::resource('group', GroupCapabilitiesController::class);

    Route::resource('group-feature', GroupFeaturesController::class)->only(['store', 'update'])->parameters(['group-feature' => 'group']);

    Route::resource('{group}/group-translation', GroupTranslationCapabilitiesController::class)->only(['store', 'update', 'destroy'])->scoped(['group_translation' => 'id']);

    Route::resource('type', TypeCapabilitiesController::class);

    Route::resource('type-feature', TypeFeaturesController::class)->only(['store', 'update'])->parameters(['type-feature' => 'type']);

    Route::resource('{type}/type-translation', TypeTranslationCapabilitiesController::class)->only(['store', 'update', 'destroy'])->scoped(['type_translation' => 'id']);

    Route::resource('behavior', BehaviorCapabilitiesController::class);

    Route::resource('classification', ClassificationCapabilitiesController::class);
});
