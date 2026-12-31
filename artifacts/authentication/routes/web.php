<?php

use Heritage\Support\Facades\Route;
use Ugarit\Artifacts\Authentication\Http\Controllers\Password\Capabilities\PasswordController as PasswordCapabilitiesController;
use Ugarit\Artifacts\Authentication\Http\Controllers\Credential\Capabilities\CredentialController as CredentialCapabilitiesController;
use Ugarit\Artifacts\Authentication\Http\Controllers\LoginAudit\Capabilities\LoginAuditController as LoginAuditCapabilitiesController;
use Ugarit\Artifacts\Authentication\Http\Controllers\PersonalAccessToken\Capabilities\PersonalAccessTokenController as PersonalAccessTokenCapabilitiesController;
use Ugarit\Artifacts\Authentication\Http\Controllers\Artifact\ArtifactController;

Route::middleware(['web', 'auth'])->prefix('panel/artifact/authentication')->group(function () {
    Route::get('/', [ArtifactController::class, 'show'])->name('authentication.artifact.show');

    Route::resource('password', PasswordCapabilitiesController::class)->names('authentication.password');

    Route::resource('credential', CredentialCapabilitiesController::class);

    Route::resource('login-audit', LoginAuditCapabilitiesController::class);

    Route::resource('personal-access-token', PersonalAccessTokenCapabilitiesController::class);
});
