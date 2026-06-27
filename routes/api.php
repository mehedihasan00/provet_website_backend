<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ContactMapController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EventCategoryController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\HeroBannerController;
use App\Http\Controllers\HomePageAboutController;
use App\Http\Controllers\JobTypeController;
use App\Http\Controllers\MainAboutController;
use App\Http\Controllers\ManagementTeamController;
use App\Http\Controllers\OurTeamController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductsCompanyController;
use App\Http\Controllers\ServiceController;

use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/product-category', [ProductCategoryController::class, 'store']);

    Route::post('/save-update-product-company', [ProductsCompanyController::class, 'store']);
    Route::delete('/delete-product-company/{id}', [ProductsCompanyController::class, 'destroy']);

    Route::post('/save-update-product', [ProductController::class, 'store']);
    Route::delete('/delete-product/{id}', [ProductController::class, 'destroy']);

    Route::post('/save-update-service', [ServiceController::class, 'store']);
    Route::delete('/delete-service/{id}', [ServiceController::class, 'destroy']);

    Route::post('/save-update-our-team', [OurTeamController::class, 'store']);
    Route::delete('/delete-our-team/{id}', [OurTeamController::class, 'destroy']);

    Route::post('/save-update-management-team', [ManagementTeamController::class, 'store']);
    Route::delete('/delete-management-team/{id}', [ManagementTeamController::class, 'destroy']);

    Route::post('/save-update-partner', [PartnerController::class, 'store']);
    Route::delete('/delete-partner/{id}', [PartnerController::class, 'destroy']);

    Route::post('/save-update-event-category', [EventCategoryController::class, 'store']);

    Route::post('/save-update-event', [EventsController::class, 'store']);
    Route::delete('/delete-event/{id}', [EventsController::class, 'destroy']);

    Route::post('/save-update-blog-category', [BlogCategoryController::class, 'store']);

    Route::post('/save-update-blog', [BlogController::class, 'store']);
    Route::delete('/delete-blog/{id}', [BlogController::class, 'destroy']);

    Route::post('/save-update-department', [DepartmentController::class, 'store']);

    Route::post('/save-update-job-type', [JobTypeController::class, 'store']);

    Route::post('/save-update-career', [CareerController::class, 'store']);
    Route::delete('/delete-career/{id}', [CareerController::class, 'destroy']);

    Route::delete('/delete-contact/{id}', [ContactUsController::class, 'destroy']);
    Route::get('/get-contacts-list', [ContactUsController::class, 'index']);
    Route::get('/get-contact-by-slug/{slug}', [ContactUsController::class, 'show']);


    Route::post('/save-update-hero-banner', [HeroBannerController::class, 'store']);
    Route::delete('/delete-hero-banner/{id}', [HeroBannerController::class, 'destroy']);

    Route::post('/save-update-home-page-about', [HomePageAboutController::class, 'store']);

    Route::post('/save-update-main-about', [MainAboutController::class, 'store']);

    Route::post('/save-update-contact-map', [ContactMapController::class, 'store']);

});

Route::get('/product-categories', [ProductCategoryController::class, 'index']);
Route::get('/product-category/{slug}', [ProductCategoryController::class, 'show']);

Route::get('/get-product-companies-list', [ProductsCompanyController::class, 'index']);
Route::get('/get-product-companies-list-web', [ProductsCompanyController::class, 'indexWeb']);
Route::get('/get-product-companies-list-dropdown', [ProductsCompanyController::class, 'indexDropdown']);
Route::get('/get-product-company-by-slug/{slug}', [ProductsCompanyController::class, 'show']);

Route::get('/get-products-list', [ProductController::class, 'index']);
Route::get('/get-product-by-slug/{slug}', [ProductController::class, 'show']);

Route::get('/get-services-list', [ServiceController::class, 'index']);
Route::get('/get-service-by-id/{id}', [ServiceController::class, 'show']);

Route::get('/get-our-teams-list', [OurTeamController::class, 'index']);
Route::get('/get-our-teams-list-web', [OurTeamController::class, 'indexWeb']);
Route::get('/get-our-team-by-id/{id}', [OurTeamController::class, 'show']);

Route::get('/get-management-teams-list', [ManagementTeamController::class, 'index']);
Route::get('/get-management-teams-list-web', [ManagementTeamController::class, 'indexWeb']);
Route::get('/get-management-team-by-id/{id}', [ManagementTeamController::class, 'show']);

Route::get('/get-partners-list', [PartnerController::class, 'index']);
Route::get('/get-partners-list-web', [PartnerController::class, 'indexWeb']);
Route::get('/get-partner-by-id/{id}', [PartnerController::class, 'show']);

Route::get('/get-event-categories-list', [EventCategoryController::class, 'index']);
Route::get('/get-event-category-by-slug/{slug}', [EventCategoryController::class, 'show']);

Route::get('/get-events-list', [EventsController::class, 'index']);
Route::get('/get-events-list-web', [EventsController::class, 'indexWeb']);
Route::get('/get-event-by-slug/{slug}', [EventsController::class, 'show']);

Route::get('/get-blog-categories-list', [BlogCategoryController::class, 'index']);
Route::get('/get-blog-categories-list-web', [BlogCategoryController::class, 'indexWeb']);
Route::get('/get-blog-category-by-slug/{slug}', [BlogCategoryController::class, 'show']);

Route::get('/get-blogs-list', [BlogController::class, 'index']);
Route::get('/get-blogs-list-web', [BlogController::class, 'indexWeb']);
Route::get('/get-blog-by-slug/{slug}', [BlogController::class, 'show']);

Route::get('/get-departments-list', [DepartmentController::class, 'index']);
Route::get('/get-departments-list-web', [DepartmentController::class, 'indexWeb']);
Route::get('/get-department-by-slug/{slug}', [DepartmentController::class, 'show']);

Route::get('/get-job-types-list', [JobTypeController::class, 'index']);
Route::get('/get-job-types-list-web', [JobTypeController::class, 'indexWeb']);
Route::get('/get-job-type-by-slug/{slug}', [JobTypeController::class, 'show']);

Route::get('/get-careers-list', [CareerController::class, 'index']);
Route::get('/get-careers-list-web', [CareerController::class, 'indexWeb']);
Route::get('/get-career-by-slug/{slug}', [CareerController::class, 'show']);

Route::post('/save-update-contact', [ContactUsController::class, 'store']);

Route::get('/get-hero-banners-list', [HeroBannerController::class, 'index']);
Route::get('/get-hero-banners-list-web', [HeroBannerController::class, 'indexWeb']);
Route::get('/get-hero-banner-by-id/{id}', [HeroBannerController::class, 'show']);

Route::get('/get-home-page-abouts-list', [HomePageAboutController::class, 'index']);
Route::get('/get-home-page-about-by-id/{id}', [HomePageAboutController::class, 'show']);

Route::get('/get-main-abouts-list', [MainAboutController::class, 'index']);
Route::get('/get-main-about-by-id/{id}', [MainAboutController::class, 'show']);

Route::get('/get-contact-maps-list', [ContactMapController::class, 'index']);
Route::get('/get-contact-map-by-id/{id}', [ContactMapController::class, 'show']);


