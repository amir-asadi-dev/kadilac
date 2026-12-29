<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Middleware\Check_roles;
use App\Http\Middleware\CheckUser;
use App\Http\Middleware\checkPermission_title;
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
use App\Http\controllers\RoleController;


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

Route::get('/body_statuses', function () {
    Schema::table('body_statuses', function (Blueprint $table) {
        // $table->string('type')->nullable()->after('model')->nullable();
        $table->string('color_car')->after('summry')->nullable();
        $table->string('interior_car')->after('color_car')->nullable();
    });
});

Route::get('/notice_cars', function () {
    Schema::table('notice_cars', function (Blueprint $table) {
        $table->string('brand')->after('id');
        $table->string('user_id')->after('brand');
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


Route::get('/', function () {
    return view('home2');
})->name("home");

Route::get("/missing", function () {
    return view("ErrorePage.404");
})->name("missing");

Route::fallback(function () {
    return view("ErrorePage.404");
})->name("404");

Route::view("/loginCon", "ErrorePage.logincon")->name("logincon");

Route::group([
    "prefix" => "Notice",
    "as" => "Notice.",
    "controller" => NoticeCarController::class
], function () {
    Route::get('/form/step', 'create')->middleware(CheckUser::class)->name("create");
    Route::get('/notice/index', 'index')->middleware(CheckUser::class)->name("index");
    Route::post('/form/store', 'store')->name('store');
    Route::post('/brand/model', 'brnad_model')->name('brnad_model');
    Route::post('/year/model', 'year_model')->name('year_model');
    Route::post('/model-tip', 'model_tip')->name("model_tip");
    // Route::post('/form/store', 'store')->name('store');/
    Route::post('/brand/model', 'brnad_model')->name('brnad_model');
    Route::post('/year/model', 'year_model')->name('year_model');
});


Route::group([
    'prefix' => 'brand',
    'as' => 'brand.',
    'controller' => BrandController::class,
], function () {
    Route::post('/store', 'store')->name('store');
    Route::post('update', 'update')->name('update');
    Route::get('delete/{brand}', 'delete')->name('delete')->middleware([CheckUser::class, checkPermission_title::class . ":حذف برند"]);
    Route::get('/create', 'create')->name('create')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن برند"]);
    Route::get('edit/{brand}', 'edit')->name('edit')->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش برند"]);
    Route::get('index', 'index')->name('index')->middleware([CheckUser::class, checkPermission_title::class . ":لیست برند"]);
    Route::get('single/{id}', 'single')->name('single')->middleware([CheckUser::class, checkPermission_title::class . ":سینگل برند"]);
});

Route::group([
    'prefix' => 'modell',
    'as' => 'modell.',
    'controller' => ModellController::class,
], function () {
    Route::post('/store', 'store')->name('store');
    Route::post('update', 'update')->name('update');
    Route::get('/create', 'create')->name('create')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن مدل"]);
    Route::get('edit/{modell}', 'edit')->name('edit')->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش مدل"]);
    Route::get('delete/{modell}', 'delete')->name('delete')->middleware([CheckUser::class, checkPermission_title::class . ":حذف مدل"]);
    Route::get('index', 'index')->name('index')->middleware([CheckUser::class, checkPermission_title::class . ":لیست مدل"]);
});

Route::group([
    'prefix' => 'tip',
    'as' => 'tip.',
    'controller' => TipController::class,
], function () {
    Route::post('/store', 'store')->name('store');
    Route::post('update', 'update')->name('update');
    Route::get('/create', 'create')->name('create')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن تیپ"]);
    Route::get('edit/{tip}', 'edit')->name('edit')->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش تیپ"]);
    Route::get('delete/{tip}', 'delete')->name('delete')->middleware([CheckUser::class, checkPermission_title::class . ":حذف تیپ"]);
    Route::get('index', 'index')->name('index')->middleware([CheckUser::class, checkPermission_title::class . ":لیست تیپ"]);
});

Route::group([
    'prefix' => 'car_body_type',
    'as' => 'car_body_type.',
    'controller' => CarBodyTypeController::class,
], function () {
    Route::post('/store', 'store')->name('store');
    Route::post('update', 'update')->name('update');
    Route::get('/create', 'create')->name('create')->middleware([CheckUser::class, checkPermission_title::class . ":مدل بدنه"]);
    Route::get('edit/{car_body_type}', 'edit')->name('edit')->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش نوع بدنه"]);
    Route::get('delete/{car_body_type}', 'delete')->name('delete')->middleware([CheckUser::class, checkPermission_title::class . ":حذف نوع بدنه"]);
    Route::get('index', 'index')->name('index')->middleware([CheckUser::class, checkPermission_title::class . ":لیست بدنه"]);
});

Route::group([
    'prefix' => 'country_of_manufacture',
    'as' => 'country_of_manufacture.',
    'controller' => CountryOfManufactureController::class,
], function () {
    Route::post('/store', 'store')->name('store');
    Route::post('update', 'update')->name('update');
    Route::get('/create', 'create')->name('create')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن کشور تولید کننده"]);
    Route::get('edit/{country_of_manufacture}', 'edit')->name('edit')->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش کشور تولید کننده"]);
    Route::get('delete/{country_of_manufacture}', 'delete')->name('delete')->middleware([CheckUser::class, checkPermission_title::class . ":حذف کشور تولید کننده"]);
    Route::get('index', 'index')->name('index')->middleware([CheckUser::class, checkPermission_title::class . ":لیست کشور تولید کننده"]);
});

Route::group([
    'prefix' => 'body_status',
    'as' => 'body_status.',
    'controller' => BodyStatusController::class,
], function () {
    Route::post('update', 'update')->name('update');
    Route::get('/create', 'create')->name('create')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن وضعیت بدنه"]);
    Route::get('/create_color_car', 'create_color_car')->name('create_color_car')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن وضعیت بدنه"]);
    Route::get('/create_interior_color', 'create_interior_color')->name('create_interior_color')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن وضعیت بدنه"]);
    Route::get('edit/{body_status}', 'edit')->name('edit')->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش وضعیت بدنه"]);
    Route::get('delete/{body_status}', 'delete')->name('delete')->middleware([CheckUser::class, checkPermission_title::class . ":حذف وضعیت بدنه"]);
    Route::get('index', 'index')->name('index')->middleware([CheckUser::class, checkPermission_title::class . ":لیست وضعیت بدنه"]);
    Route::get('index_color_car', 'index_color_car')->name('index_color_car')->middleware([CheckUser::class, checkPermission_title::class . ":لیست وضعیت بدنه"]);
    Route::get('index_interior_color', 'index_interior_color')->name('index_interior_color')->middleware([CheckUser::class, checkPermission_title::class . ":لیست وضعیت بدنه"]);
    Route::post('/store' , 'store')->name('store')->middleware([CheckUser::class, checkPermission_title::class . ":لیست وضعیت بدنه"]);
    Route::post('/store_color_car' , 'store_color_car')->name('store_color_car')->middleware([CheckUser::class, checkPermission_title::class . ":لیست وضعیت بدنه"]);
    Route::post('/store_interior_color' , 'store_interior_color')->name('store_interior_color')->middleware([CheckUser::class, checkPermission_title::class . ":لیست وضعیت بدنه"]);
    Route::post('/store', 'store')->name('store');                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
    Route::post('update', 'update')->name('update');
    Route::get('/create', 'create')->name('create')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن وضعیت بدنه"]);
    Route::get('edit/{body_status}', 'edit')->name('edit')->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش وضعیت بدنه"]);
    Route::get('delete/{body_status}', 'delete')->name('delete')->middleware([CheckUser::class, checkPermission_title::class . ":حذف وضعیت بدنه"]);
    Route::get('index', 'index')->name('index')->middleware([CheckUser::class, checkPermission_title::class . ":لیست وضعیت بدنه"]);
});

Route::group([
    'prefix' => 'engine_displacement',
    'as' => 'engine_displacement.',
    'controller' => EngineDisplacementController::class,
], function () {
    Route::post('/store', 'store')->name('store');
    Route::post('update', 'update')->name('update');
    Route::get('/create', 'create')->name('create')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن حجم موتور"]);
    Route::get('edit/{engine_displacement}', 'edit')->name('edit')->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش حجم موتور"]);
    Route::get('delete/{engine_displacement}', 'delete')->name('delete')->middleware([CheckUser::class, checkPermission_title::class . ":حذف حجم موتور"]);
    Route::get('index', 'index')->name('index')->middleware([CheckUser::class, checkPermission_title::class . ":لیست حجم موتور"]);
});

Route::group([
    'prefix' => 'year_of_manufacture',
    'as' => 'year_of_manufacture.',
    'controller' => YearOfManufactureController::class,
], function () {
    Route::post('/store', 'store')->name('store');
    Route::post('update', 'update')->name('update');
    Route::get('/create', 'create')->name('create')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن سال تولید"]);
    Route::get('edit/{year_of_manufacture}', 'edit')->name('edit')->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش سال تولید"]);
    Route::get('delete/{year_of_manufacture}', 'delete')->name('delete')->middleware([CheckUser::class, checkPermission_title::class . ":حذف سال تولید"]);
    Route::get('index', 'index')->name('index')->middleware([CheckUser::class, checkPermission_title::class . ":لیست سال تولید"]);

});

Route::group([
    'prefix' => 'company',
    'as' => 'company.',
    'controller' => CompanyController::class,
], function () {
    Route::post('/store', 'store')->name('store');
    Route::post('update', 'update')->name('update');
    Route::get('/create', 'create')->name('create')->middleware([CheckUser::class, checkPermission_title::class . ":افزودن کمپانی"]);
    Route::get('edit/{company}', 'edit')->name('edit')->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش کمپانی"]);
    Route::get('delete/{company}', 'delete')->name('delete')->middleware([CheckUser::class, checkPermission_title::class . ":حذف کمپانی"]);
    Route::get('index', 'index')->name('index')->middleware([CheckUser::class, checkPermission_title::class . ":لیست کمپانی"]);
});

Route::group([
    "prefix" => "User",
    "as" => "User.",
    "controller" => UserController::class
], function () {
    Route::post("/signup", "create")->name("signup");
    Route::post("/login", "login")->name("login");
    Route::post("/createUser", "createUser")->name("createUser");
    Route::post("/update", "update")->name("update");
    Route::post("updateProfile", "updateProfile")->name("updateProfile");
    Route::get("/logincon", "logincon");
    Route::get("loginPage", "loginPage")->name("loginPage");
    Route::get("signupPage", "signupPage")->name("signupPage");
    Route::get("/profile", "profile")->name("profile")->middleware(CheckUser::class);
    Route::get("/userCreate", "userCreate")->name("userCreate")->middleware([CheckUser::class, checkPermission_title::class . ":افزودن کاربران"]);
    Route::get("/list", "list")->name("list")->middleware([CheckUser::class, checkPermission_title::class . ":لیست کاربران"]);
    Route::get("/logOut/{id}", "logOut")->name("logOut")->middleware(CheckUser::class);
    Route::get("/delete/{id}", "delete")->name("delete")->middleware([CheckUser::class, checkPermission_title::class . ":حذف کاربران"]);
    Route::get("/edite/{id}", "edite")->name("edite")->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش کاربران"]);
    Route::get("/single/{id}", "single")->name("single")->middleware([CheckUser::class, checkPermission_title::class . ":سینگل کاربران"]);
    Route::get("/editeProfile/{id}", "editeProfile")->name("editeProfile")->middleware([CheckUser::class]);
});

Route::group([
    "prefix"=>"Role",
    "as"=>"Role.",
    "controller"=>RoleController::class
], function(){
    Route::post("/createRol", "createRol")->name("createRol");
    Route::post("/update", "update")->name("update");
    Route::get("/role", "role")->name("role")->middleware([CheckUser::class, checkPermission_title::class . ":افزودن نقش"]);
    Route::get("/list", "list")->name("list")->middleware([CheckUser::class, checkPermission_title::class . ":لیست نقش"]);
    Route::get("/single/{id}", "single")->name("single")->middleware([CheckUser::class, checkPermission_title::class . ":سینگل نقش"]);
    Route::get("/edite/{id}", "edite")->name("edite")->middleware([CheckUser::class, checkPermission_title::class . ":ویرایش نقش"]);
    Route::get("/delete/{id}", "delete")->name("delete")->middleware([CheckUser::class, checkPermission_title::class . ":حذف نقش"]);
});