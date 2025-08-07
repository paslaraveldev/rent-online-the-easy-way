<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ListingsController;

use App\Http\Controllers\BookingsController;
use App\Http\Controllers\ReviewsController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\PropertyImagesController;
use App\Http\Controllers\AmenitiesController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LikesController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TenantLikesController;
use App\Http\Controllers\TenantMessageController;
use App\Http\Controllers\TenantBookingController;
use App\Http\Controllers\TenantReviewController;

use App\Http\Controllers\AboutController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\UserPolicyController;
use App\Http\Controllers\FeaturedListingsController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\AdminTestimonialController;


// Generic dashboard route to handle role-based redirection
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isOwner()) {
        return redirect()->route('owner.dashboard');
    } elseif ($user->isTenant()) {
        return redirect()->route('tenant.dashboard');
    } else {
        return redirect()->route('guest.dashboard');
    }
})->name('dashboard');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
});

// Owner Routes
Route::middleware(['auth'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'owner'])->name('dashboard');
});

// Tenant Routes
Route::middleware(['auth'])->prefix('tenant')->name('tenant.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'tenant'])->name('dashboard');
});

// Guest Routes (if applicable)
Route::middleware(['auth'])->prefix('guest')->name('guest.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'guest'])->name('dashboard');
});
// Update main dashboard route
Route::get('/', [DashboardController::class, 'index'])
    ->middleware([\App\Http\Middleware\PoliciesAccepted::class])
    ->name('frontend.index');




Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/policies/accept/{user}', [AuthController::class, 'showPoliciesForm'])->name('policies.accept');
Route::post('/policies/accept/{user}', [AuthController::class, 'acceptPolicies']);
Route::get('/login', function () { return view('auth.login'); })->name('auth.login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
Route::put('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');


// Admin Routes - Protected with AdminMiddleware
Route::prefix('admin')->middleware(['web', 'auth', 'App\Http\Middleware\AdminMiddleware'])->name('admin.')->group(function () {
    
    // About Management
    Route::get('/about', [AboutController::class, 'adminIndex'])->name('about.index'); 
    Route::get('/about/create', [AboutController::class, 'create'])->name('about.create');
    Route::post('/about', [AboutController::class, 'store'])->name('about.store');
    Route::get('/about/{id}/edit', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('/about/{id}', [AboutController::class, 'update'])->name('about.update');
    Route::delete('/about/{id}', [AboutController::class, 'destroy'])->name('about.destroy');
    Route::get('/about/{id}', [AboutController::class, 'show'])->name('about.show');

    // Team Management
    Route::prefix('team')->name('team.')->group(function () {
        Route::get('/', [TeamController::class, 'index'])->name('index');
        Route::get('/create', [TeamController::class, 'create'])->name('create');
        Route::post('/', [TeamController::class, 'store'])->name('store');
        Route::get('/{team}/edit', [TeamController::class, 'edit'])->name('edit');
        Route::put('/{team}', [TeamController::class, 'update'])->name('update');
        Route::delete('/{team}', [TeamController::class, 'destroy'])->name('destroy');
    });

    // Testimonials Management
    Route::prefix('testimonials')->name('testimonials.')->group(function () {
        Route::get('/', [AdminTestimonialController::class, 'index'])->name('index');
        Route::put('/{id}/approve', [AdminTestimonialController::class, 'approve'])->name('approve');
        Route::put('/{id}/disapprove', [AdminTestimonialController::class, 'disapprove'])->name('disapprove');
        Route::delete('/{id}', [AdminTestimonialController::class, 'destroy'])->name('destroy');
    });

    // Policies Management
    Route::resource('policies', PolicyController::class)->names('policies');
    Route::resource('user-policies', UserPolicyController::class)->names('user-policies');
});


// Categories
Route::resource('categories', CategoryController::class);

// owner routes
Route::prefix('owner')->middleware('auth')->group(function () {
    Route::get('/listings', [ListingsController::class, 'index'])->name('listings.index');
    Route::get('/listings/create', [ListingsController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingsController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing}', [ListingsController::class, 'show'])->name('listings.show');
    Route::get('/listings/{listing}/edit', [ListingsController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingsController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingsController::class, 'destroy'])->name('listings.destroy');


     // Bookings Routes
    Route::get('/bookings', [BookingsController::class, 'index'])->name('bookings.index');
    Route::get('/listings/{listing}/book', [BookingsController::class, 'create'])->name('bookings.create');
    Route::post('/listings/{listing}/book', [BookingsController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingsController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}', [BookingsController::class, 'update'])->name('bookings.update');
    Route::delete('/bookings/{booking}', [BookingsController::class, 'destroy'])->name('bookings.destroy');

     // Reviews Routes
    Route::get('/reviews', [ReviewsController::class, 'index'])->name('reviews.index');
    Route::get('/listings/{listing}/review', [ReviewsController::class, 'create'])->name('reviews.create');
    Route::post('/listings/{listing}/review', [ReviewsController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{review}', [ReviewsController::class, 'show'])->name('reviews.show');
    Route::get('/reviews/{review}/edit', [ReviewsController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewsController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewsController::class, 'destroy'])->name('reviews.destroy');
      
      // favorites
     Route::get('/favorites', [FavoritesController::class, 'index'])->name('favorites.index');
    Route::post('/listings/{listing}/favorite', [FavoritesController::class, 'store'])->name('favorites.store');
    Route::delete('/listings/{listing}/favorite', [FavoritesController::class, 'destroy'])->name('favorites.destroy');
    Route::post('/listings/{listing}/favorite/toggle', [FavoritesController::class, 'toggle'])->name('favorites.toggle');


               // listing images
     Route::get('/listings/{listing}/images', [PropertyImagesController::class, 'index'])->name('property_images.index');
    Route::get('/listings/{listing}/images/create', [PropertyImagesController::class, 'create'])->name('property_images.create');
    Route::post('/listings/{listing}/images', [PropertyImagesController::class, 'store'])->name('property_images.store');
    Route::get('/listings/{listing}/images/{propertyImage}', [PropertyImagesController::class, 'show'])->name('property_images.show');
    Route::get('/listings/{listing}/images/{propertyImage}/edit', [PropertyImagesController::class, 'edit'])->name('property_images.edit');
    Route::put('/listings/{listing}/images/{propertyImage}', [PropertyImagesController::class, 'update'])->name('property_images.update');
    Route::delete('/listings/{listing}/images/{propertyImage}', [PropertyImagesController::class, 'destroy'])->name('property_images.destroy');
  
             // Ammenities
  Route::get('/amenities', [AmenitiesController::class, 'index'])->name('amenities.index');
    Route::get('/amenities/create', [AmenitiesController::class, 'create'])->name('amenities.create');
    Route::post('/amenities', [AmenitiesController::class, 'store'])->name('amenities.store');
    Route::get('/amenities/{amenity}', [AmenitiesController::class, 'show'])->name('amenities.show');
    Route::get('/amenities/{amenity}/edit', [AmenitiesController::class, 'edit'])->name('amenities.edit');
    Route::put('/amenities/{amenity}', [AmenitiesController::class, 'update'])->name('amenities.update');
    Route::delete('/amenities/{amenity}', [AmenitiesController::class, 'destroy'])->name('amenities.destroy');

// likes routea
    Route::post('/listings/{listing}/like', [LikesController::class, 'store'])->name('likes.store');
    Route::delete('/listings/{listing}/like', [LikesController::class, 'destroy'])->name('likes.destroy');
    Route::post('/listings/{listing}/toggle-like', [LikesController::class, 'toggle'])->name('likes.toggle');

});

Route::middleware('auth')->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create/{parent_id?}', [MessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    // Existing routes...
    Route::get('/amenities', [AmenitiesController::class, 'index'])->name('amenities.index');
    Route::get('/favorites', [FavoritesController::class, 'index'])->name('favorites.index');
    Route::get('/reviews', [ReviewsController::class, 'index'])->name('reviews.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll'); // Corrected

    // Existing routes...
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create/{parent_id?}', [MessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
});


Route::post('/listings/{listing}/tenant-toggle-like', [TenantLikesController::class, 'toggle'])->name('tenant-likes.toggle')->middleware('auth');


// Tenant Routes
Route::middleware(['auth'])->prefix('tenant')->name('tenant.')->group(function () {
      


    // Message Routes
    Route::get('/messages', [TenantMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{id}', [TenantMessageController::class, 'show'])->name('messages.show');
    Route::post('/messages', [TenantMessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/{id}/reply', [TenantMessageController::class, 'reply'])->name('messages.reply');
    Route::post('/messages/whatsapp', [TenantMessageController::class, 'sendViaWhatsApp'])->name('messages.whatsapp');

        // Booking Routes
    Route::get('/bookings', [TenantBookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [TenantBookingController::class, 'store'])->name('bookings.store');

      // Review Routes
  Route::get('/reviews', [TenantReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews', [TenantReviewController::class, 'store'])->name('reviews.store');
});
Route::middleware('auth')->group(function () {
    Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
});



// public routes
Route::get('/about', [AboutController::class, 'index'])->name('about.index');

// FeaturedListings
Route::get('/find-room', [FeaturedListingsController::class, 'roomsApartments'])->name('featured.rooms-apartments');
Route::get('/hotels-restaurants', [FeaturedListingsController::class, 'hotelsRestaurants'])->name('featured.hotels-restaurants');