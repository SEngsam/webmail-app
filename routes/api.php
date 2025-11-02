<?php

use App\Http\Controllers\MailController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('mail/folder/{folder}', function (Request $request, $folder) {
  
    $userMail = session('mail');
    if (!$userMail) {
        return response()->json(['messages' => []], 401);
    }

    $messages = $userMail['messages_cache'][$folder] ?? [];
    return response()->json(['messages' => $messages]);
});
