<?php

use App\Models\DocumentRequest;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn(Request $request) => $request->user());

    Route::get('/residents', fn() => Resident::paginate(20));
    Route::get('/residents/{resident}', fn(Resident $resident) => $resident->load('household'));

    Route::get('/requests', fn() => DocumentRequest::with(['resident', 'documentType'])->latest()->paginate(20));
    Route::get('/requests/{documentRequest}', fn(DocumentRequest $documentRequest) => $documentRequest->load(['resident', 'documentType']));
});
