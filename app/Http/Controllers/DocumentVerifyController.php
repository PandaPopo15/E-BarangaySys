<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;

class DocumentVerifyController extends Controller
{
    public function verify(string $controlNumber)
    {
        $request = DocumentRequest::where('control_number', $controlNumber)
            ->with(['resident', 'documentType', 'processedBy'])
            ->first();

        return view('verify', compact('request', 'controlNumber'));
    }
}
