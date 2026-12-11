1) routes/web.php - add at the top:
   use App\Http\Controllers\ProfilePhotoController;

   and inside the existing Route::middleware('auth')->group(function () { ... }) next to the other profile routes:
   Route::post('/profile/photo', [ProfilePhotoController::class, 'update'])->name('profile.photo.update');
   Route::delete('/profile/photo', [ProfilePhotoController::class, 'destroy'])->name('profile.photo.destroy');

2) Terminal, inside the project folder:
   php artisan migrate
   php artisan storage:link
   php artisan view:clear
