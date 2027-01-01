<?php

use Heritage\Support\Facades\Route;
use Ugarit\Artifacts\Contacts\Http\Controllers\Artifact\ArtifactController;
use Ugarit\Artifacts\Contacts\Http\Controllers\Contact\Capabilities\ContactController as ContactCapabilitiesController;

Route::middleware(['web', 'auth'])->prefix('panel/artifact/contacts')->group(function () {
    Route::get('/', [ArtifactController::class, 'show'])->name('contacts.artifact.show');

    Route::resource('contact', ContactCapabilitiesController::class);
});
