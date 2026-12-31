<?php

use Heritage\Support\Facades\Route;
use Ugarit\Artifacts\Company\Http\Controllers\Branch\Features\BranchController as BranchFeaturesController;
use Ugarit\Artifacts\Company\Http\Controllers\Branch\Capabilities\BranchController as BranchCapabilitiesController;
use Ugarit\Artifacts\Company\Http\Controllers\Branch\Capabilities\BranchTranslationController as BranchTranslationCapabilitiesController;
use Ugarit\Artifacts\Company\Http\Controllers\Department\Capabilities\DepartmentController as DepartmentCapabilitiesController;
use Ugarit\Artifacts\Company\Http\Controllers\Sector\Services\SectorController as SectorServicesController;
use Ugarit\Artifacts\Company\Http\Controllers\Sector\UseCases\SectorController as SectorUseCasesController;
use Ugarit\Artifacts\Company\Http\Controllers\Sector\UseCases\SectorTranslationController as SectorTranslationUseCasesController;

use Ugarit\Artifacts\Company\Http\Controllers\Metric\Services\MetricController as MetricServicesController;
use Ugarit\Artifacts\Company\Http\Controllers\Metric\UseCases\MetricController as MetricUseCasesController;
use Ugarit\Artifacts\Company\Http\Controllers\Statistic\Services\StatisticController as StatisticServicesController;
use Ugarit\Artifacts\Company\Http\Controllers\Statistic\UseCases\StatisticController as StatisticUseCasesController;
use Ugarit\Artifacts\Company\Http\Controllers\Statistic\UseCases\StatisticTranslationController as StatisticTranslationUseCasesController;
use Ugarit\Artifacts\Company\Http\Controllers\Artifact\ArtifactController;

Route::middleware(['web', 'auth', 'verified'])->prefix('panel/artifact/company')->group(function () {
    Route::get('/', [ArtifactController::class, 'show'])->name('company.artifact.show');

    Route::resource('branch', BranchCapabilitiesController::class);
    Route::resource('branch-feature', BranchFeaturesController::class)->only(['store', 'update'])->parameters(['branch-feature' => 'branch']);
    Route::resource('branch-service', BranchFeaturesController::class)->only(['store', 'update'])->parameters(['branch-service' => 'branch']);
    Route::resource('{branch}/branch-translation', BranchTranslationCapabilitiesController::class)
        ->only(['store', 'update', 'destroy'])
        ->scoped(['branch_translation' => 'id']);

    Route::resource('department', DepartmentCapabilitiesController::class);

    Route::resource('sector', SectorUseCasesController::class);
    Route::resource('sector-service', SectorServicesController::class)->only(['store', 'update'])->parameters(['sector-service' => 'sector']);
    Route::resource('{sector}/sector-translation', SectorTranslationUseCasesController::class)->only(['store', 'update', 'destroy']);

    Route::resource('metric', MetricUseCasesController::class);
    Route::resource('metric-service', MetricServicesController::class)->only(['store', 'update'])->parameters(['metric-service' => 'metric']);

    Route::resource('statistic', StatisticUseCasesController::class);
    Route::resource('statistic-service', StatisticServicesController::class)->only(['store', 'update'])->parameters(['statistic-service' => 'statistic']);
    Route::resource('{statistic}/statistic-translation', StatisticTranslationUseCasesController::class)->only(['store', 'update', 'destroy']);
});
