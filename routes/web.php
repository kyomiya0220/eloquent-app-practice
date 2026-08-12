<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// これだけで一覧・作成・保存・編集・更新・削除のルートがすべて一発で定義されます
Route::resource('posts', PostController::class);

