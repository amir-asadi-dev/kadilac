<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Http\controllers\ProductController;
use App\Http\controllers\CategoryController;
use App\Http\controllers\UserController;
use App\Http\controllers\BrandController;
use App\Http\controllers\ModellController;
use App\Http\controllers\CarBodyTypeController;
use App\Http\controllers\BodyStatusController;
use App\Http\controllers\CountryOfManufactureController;
use App\Http\controllers\EngineDisplacementController;
use App\Http\controllers\YearOfManufactureController;
use App\Http\controllers\CompanyController;
use App\Http\controllers\TipController;
use App\Http\controllers\NoticeCarController;


use App\Http\Middleware\Check_roles;
use App\Http\Middleware\CheckUser;
use App\Http\Middleware\checkPermission_title;


Route::get('/', function () {
    return view('home2');
})->name("home");

Route::get('/form/step', [NoticeCarController::class, 'create']);
Route::get('/notice/index', [NoticeCarController::class, 'index']);
Route::post('/form/store', [NoticeCarController::class, 'store'])->name('store');
Route::post('/brand/model', [NoticeCarController::class, 'brnad_model'])->name('brnad_model');
Route::post('/year/model', [NoticeCarController::class, 'year_model'])->name('year_model');
Route::post('/model-tip', [NoticeCarController::class, 'model_tip']);
Route::get('/form/step' , [NoticeCarController::class , 'create']);
Route::get('/notice/index' , [NoticeCarController::class , 'index']);
Route::post('/form/store' , [NoticeCarController::class , 'store'])->name('store');
Route::post('/brand/model' , [NoticeCarController::class , 'brnad_model'])->name('brnad_model');
Route::post('/year/model' , [NoticeCarController::class , 'year_model'])->name('year_model');

// Route::get('/form/step', function () {
//     return view("form");
// });

Route::get('/car_body_types', function () {
    Schema::table('car_body_types', function (Blueprint $table) {
        $table->string('is_active')->nullable()->after('title');
        $table->string('show_in_home')->nullable()->after('is_active');
    });
});

Route::get('/notice_cars/type', function () {
    Schema::table('notice_cars', function (Blueprint $table) {
        $table->string('type')->nullable()->after('model')->nullable();
    });
});

Route::get('/notice_cars', function () {
    Schema::table('notice_cars', function (Blueprint $table) {
        $table->string('brand')->after('id');
        $table->string('model')->after('brand');
        $table->string('year')->after('model');
        $table->string('use_car')->after('year');
        $table->string('color_car')->after('use_car');
        $table->string('body_status')->after('color_car');
        $table->string('price')->after('body_status');
        $table->string('province')->after('price');
        $table->string('city')->after('province');
        $table->string('description')->nullable()->after('city');
    });
});

Route::get('/year_model_ids', function () {
    Schema::table('year_model_ids', function (Blueprint $table) {
        $table->string('year_id')->nullable()->after('id');
        $table->string('model_id')->nullable()->after('year_id');
    });
});

Route::get('/country_of_manufactures', function () {
    Schema::table('country_of_manufactures', function (Blueprint $table) {
        $table->string('is_active')->nullable()->after('description');
        $table->string('show_in_home')->nullable()->after('is_active');
    });
});

Route::get('/modells', function () {
    Schema::table('modells', function (Blueprint $table) {
        $table->string('is_active')->nullable()->after('title');
        $table->string('show_in_home')->nullable()->after('is_active');
    });
});

Route::get('/engine_displacements', function () {
    Schema::table('engine_displacements', function (Blueprint $table) {
        $table->string('summry')->nullable()->after('title');
    });
});


Route::group([
    'prefix' => 'brand',
    'as' => 'brand.',
    'controller' => BrandController::class,
], function () {

    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('edit/{brand}', 'edit')->name('edit');
    Route::get('delete/{brand}', 'delete')->name('delete');
    Route::post('update', 'update')->name('update');
    Route::get('index', 'index')->name('index');

});

Route::group([
    'prefix' => 'modell',
    'as' => 'modell.',
    'controller' => ModellController::class,
], function () {

    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('edit/{modell}', 'edit')->name('edit');
    Route::get('delete/{modell}', 'delete')->name('delete');
    Route::post('update', 'update')->name('update');
    Route::get('index', 'index')->name('index');

});

Route::group([
    'prefix' => 'tip',
    'as' => 'tip.',
    'controller' => TipController::class,
], function () {

    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('edit/{tip}', 'edit')->name('edit');
    Route::get('delete/{tip}', 'delete')->name('delete');
    Route::post('update', 'update')->name('update');
    Route::get('index', 'index')->name('index');

});

Route::group([
    'prefix' => 'car_body_type',
    'as' => 'car_body_type.',
    'controller' => CarBodyTypeController::class,
], function () {

    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('edit/{car_body_type}', 'edit')->name('edit');
    Route::get('delete/{car_body_type}', 'delete')->name('delete');
    Route::post('update', 'update')->name('update');
    Route::get('index', 'index')->name('index');

});

Route::group([
    'prefix' => 'country_of_manufacture',
    'as' => 'country_of_manufacture.',
    'controller' => CountryOfManufactureController::class,
], function () {

    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('edit/{country_of_manufacture}', 'edit')->name('edit');
    Route::get('delete/{country_of_manufacture}', 'delete')->name('delete');
    Route::post('update', 'update')->name('update');
    Route::get('index', 'index')->name('index');

});

Route::group([
    'prefix' => 'body_status',
    'as' => 'body_status.',
    'controller' => BodyStatusController::class,
], function () {

    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('edit/{body_status}', 'edit')->name('edit');
    Route::get('delete/{body_status}', 'delete')->name('delete');
    Route::post('update', 'update')->name('update');
    Route::get('index', 'index')->name('index');

});

Route::group([
    'prefix' => 'engine_displacement',
    'as' => 'engine_displacement.',
    'controller' => EngineDisplacementController::class,
], function () {

    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('edit/{engine_displacement}', 'edit')->name('edit');
    Route::get('delete/{engine_displacement}', 'delete')->name('delete');
    Route::post('update', 'update')->name('update');
    Route::get('index', 'index')->name('index');

});

Route::group([
    'prefix' => 'year_of_manufacture',
    'as' => 'year_of_manufacture.',
    'controller' => YearOfManufactureController::class,
], function () {
] , function(){

    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('edit/{year_of_manufacture}', 'edit')->name('edit');
    Route::get('delete/{year_of_manufacture}', 'delete')->name('delete');
    Route::post('update', 'update')->name('update');
    Route::get('index', 'index')->name('index');

});

Route::group([
    'prefix' => 'company',
    'as' => 'company.',
    'controller' => CompanyController::class,
], function () {

    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('edit/{company}', 'edit')->name('edit');
    Route::get('delete/{company}', 'delete')->name('delete');
    Route::post('update', 'update')->name('update');
    Route::get('index', 'index')->name('index');

});




Route::get("/missing", function () {
    return view("ErrorePage.404");
})->name("missing");

Route::fallback(function () {
    return view("ErrorePage.404");
})->name("404");

Route::group([
    "prefix" => "User",
    "as" => "User.",
    "controller" => UserController::class
], function () {
    Route::post("/signup", "create")->name("signup");
    Route::post("/login", "login")->name("login");
    Route::post("/createRol", "createRol")->name("createRol");
    Route::post("/createUser", "createUser")->name("createUser");
    Route::post("/update", "update")->name("update");
    Route::get("/logincon", "logincon");
    Route::get("loginPage", "loginPage")->name("loginPage");
    Route::get("signupPage", "signupPage")->name("signupPage");
    Route::get("/profile", "profile")->name("profile")->middleware(CheckUser::class);
    Route::get("/userCreate", "userCreate")->name("userCreate")->middleware([CheckUser::class, Check_roles::class ,checkPermission_title::class. ":افزودن کاربر"]);
    Route::get("/role", "role")->name("role")->middleware([CheckUser::class, Check_roles::class ,checkPermission_title::class. ":افزودن نقش"]);
    Route::get("/list", "list")->name("list")->middleware([CheckUser::class, Check_roles::class ,checkPermission_title::class. ":لیست کاربران"]);
    Route::get("/logOut/{id}", "logOut")->name("logOut")->middleware(CheckUser::class);
    Route::get("/delete/{id}", "delete")->name("delete")->middleware([CheckUser::class, Check_roles::class ,checkPermission_title::class. ":حذف کاربر"]);
    Route::get("/edite/{id}", "edite")->name("edite")->middleware([CheckUser::class, Check_roles::class ,checkPermission_title::class. ":ویرایش کاربر"]);
});

Route::view("/loginCon", "ErrorePage.logincon")->name("logincon");