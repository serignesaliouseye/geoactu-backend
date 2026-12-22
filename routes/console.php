<?php

use App\Models\Article;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    Article::where('status', 'scheduled')
        ->where('published_at', '<=', now())
        ->update(['status' => 'published']);
})->everyMinute()->name('publish-scheduled-articles');
