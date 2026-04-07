<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| เส้นทางทั้งหมดในไฟล์นี้จะถูก prefix ด้วย /api โดยอัตโนมัติ
| เช่น GET /api/user จะถูกกำหนดจากโค้ดข้างล่างนี้
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
