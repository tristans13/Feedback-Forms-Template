    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\FeedbackController;
    use App\Http\Controllers\HospitalFeedbackController;
    use App\Http\Controllers\RetailFeedbackController;

    Route::get('/', function () {
        return view('welcome');
    });

    Route::get('/feedback', function () {
        return view('feedback');
    });

    Route::get('/feedback', [FeedbackController::class, 'show']);
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
    Route::get('/hospital-feedback', [HospitalFeedbackController::class, 'show'])->name('hospital_feedback.show');
    Route::post('/hospital-feedback', [HospitalFeedbackController::class, 'store'])->name('hospital_feedback.store');

    Route::get('/retail-feedback', [RetailFeedbackController::class, 'show'])->name('retail_feedback.show');
    Route::post('/retail-feedback', [RetailFeedbackController::class, 'store'])->name('retail_feedback.store');
