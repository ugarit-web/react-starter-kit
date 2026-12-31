<?php

use Heritage\Support\Facades\Route;
use Ugarit\Artifacts\Registry\Http\Controllers\Artifact\ArtifactController;
use Ugarit\Artifacts\Registry\Http\Controllers\Artifact\Capabilities\ArtifactController as ArtifactCapabilitiesController;
use Ugarit\Artifacts\Registry\Http\Controllers\Artifact\Features\ArtifactController as ArtifactFeaturesController;
use Ugarit\Artifacts\Registry\Http\Controllers\Artifact\Capabilities\ArtifactTranslationController as ArtifactTranslationCapabilitiesController;
use Ugarit\Artifacts\Registry\Http\Controllers\Model\Capabilities\ModelController as ModelCapabilitiesController;
use Ugarit\Artifacts\Registry\Http\Controllers\Model\Features\ModelController as ModelFeaturesController;
use Ugarit\Artifacts\Registry\Http\Controllers\Model\Capabilities\ModelTranslationController as ModelTranslationCapabilitiesController;

Route::middleware(['web', 'auth'])->prefix('panel/artifact/registry')->group(function () {
    Route::get('/', [ArtifactController::class, 'show'])->name('registry.artifact.show');

    Route::resource('artifact', ArtifactCapabilitiesController::class);

    Route::resource('artifact-feature', ArtifactFeaturesController::class)->only(['store', 'update'])->parameters(['artifact-feature' => 'artifact']);

    Route::resource('{artifact}/artifact-translation', ArtifactTranslationCapabilitiesController::class)->only(['store', 'update', 'destroy'])->scoped(['artifact_translation' => 'id']);

    Route::resource('model', ModelCapabilitiesController::class);

    Route::resource('model-feature', ModelFeaturesController::class)->only(['store', 'update'])->parameters(['model-feature' => 'model']);

    Route::resource('{model}/model-translation', ModelTranslationCapabilitiesController::class)->only(['store', 'update', 'destroy'])->scoped(['model_translation' => 'id']);
});
