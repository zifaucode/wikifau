<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.index');
});

Route::get('/article/{slug?}', function ($slug = null) {
    return view('frontend.detail');
})->name('article.detail');

Route::get('/landing', function () {
    return view('landing');
})->name('landing');

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard.index');
    })->name('admin.dashboard');

    Route::get('/articles', function () {
        return view('admin.article.index');
    })->name('admin.articles.index');

    Route::get('/articles/create', function () {
        return view('admin.article.create');
    })->name('admin.articles.create');

    Route::get('/categories', function () {
        return view('admin.category.index');
    })->name('admin.categories.index');

    Route::get('/categories/create', function () {
        return view('admin.category.create');
    })->name('admin.categories.create');

    // Documentation Routes
    Route::prefix('documentation')->group(function () {
        Route::get('/', function () {
            return view('admin.documentation.index');
        })->name('admin.documentation.index');

        Route::get('/layouts', function () {
            return view('admin.documentation.layouts');
        })->name('admin.documentation.layouts');

        Route::get('/button', function () {
            return view('admin.documentation.button');
        })->name('admin.documentation.button');
        Route::get('/buttons', function () {
            return view('admin.documentation.button');
        });

        Route::get('/card', function () {
            return view('admin.documentation.card');
        })->name('admin.documentation.card');
        Route::get('/cards', function () {
            return view('admin.documentation.card');
        });

        Route::get('/form', function () {
            return view('admin.documentation.form');
        })->name('admin.documentation.form');
        Route::get('/forms', function () {
            return view('admin.documentation.form');
        });

        Route::get('/table', function () {
            return view('admin.documentation.table');
        })->name('admin.documentation.table');
        Route::get('/tables', function () {
            return view('admin.documentation.table');
        });

        Route::get('/alert', function () {
            return view('admin.documentation.alert');
        })->name('admin.documentation.alert');
        Route::get('/alerts', function () {
            return view('admin.documentation.alert');
        });

        Route::get('/toast', function () {
            return view('admin.documentation.toast');
        })->name('admin.documentation.toast');

        Route::get('/icon', function () {
            return view('admin.documentation.icon');
        })->name('admin.documentation.icon');
        Route::get('/icons', function () {
            return view('admin.documentation.icon');
        });

        Route::get('/timeline', function () {
            return view('admin.documentation.timeline');
        })->name('admin.documentation.timeline');

        Route::get('/text-editor', function () {
            return view('admin.documentation.text-editor');
        })->name('admin.documentation.text-editor');

        Route::get('/form-advance', function () {
            return view('admin.documentation.form-advance');
        })->name('admin.documentation.form-advance');

        Route::get('/ribbon', function () {
            return view('admin.documentation.ribbon');
        })->name('admin.documentation.ribbon');
    });
});
