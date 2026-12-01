<?php

use App\Http\Controllers\Api\V1\ActivityLogController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ConversationController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\FeedingLogController;
use App\Http\Controllers\Api\V1\HealthRecordController;
use App\Http\Controllers\Api\V1\PetController;
use App\Http\Controllers\Api\V1\PetGrowthProfileController;
use App\Http\Controllers\Api\V1\PetVaccinationScheduleController;
use App\Http\Controllers\Api\V1\ReferenceBreedController;
use App\Http\Controllers\Api\V1\ReminderController;
use App\Http\Controllers\Api\V1\StandardCareScheduleController;
use App\Http\Controllers\Api\V1\StandardVaccinationController;
use App\Http\Controllers\Api\V1\VaccinationController;
use App\Http\Controllers\Api\V1\AiChatController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\VeterinarianController;
use App\Http\Controllers\Api\V1\WeightLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/reference/breeds', [ReferenceBreedController::class, 'index']);
    Route::get('/reference/breeds/{slug}', [ReferenceBreedController::class, 'show']);
    Route::get('/reference/standard-vaccinations', [StandardVaccinationController::class, 'index']);
    Route::get('/reference/standard-care', [StandardCareScheduleController::class, 'index']);

    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::patch('/auth/profile', [AuthController::class, 'updateProfile']);

        Route::apiResource('pets', PetController::class);
        Route::get('/pets/{pet}/dashboard', DashboardController::class);

        Route::get('/pets/{pet}/vaccinations', [VaccinationController::class, 'index']);
        Route::post('/pets/{pet}/vaccinations', [VaccinationController::class, 'store']);
        Route::get('/pets/{pet}/vaccination-schedule', [PetVaccinationScheduleController::class, 'show']);
        Route::get('/pets/{pet}/growth-profile', [PetGrowthProfileController::class, 'show']);

        Route::get('/pets/{pet}/health-records', [HealthRecordController::class, 'index']);
        Route::post('/pets/{pet}/health-records', [HealthRecordController::class, 'store']);
        Route::patch('/pets/{pet}/health-records/{healthRecord}', [HealthRecordController::class, 'update']);
        Route::delete('/pets/{pet}/health-records/{healthRecord}', [HealthRecordController::class, 'destroy']);

        Route::get('/pets/{pet}/feedings', [FeedingLogController::class, 'index']);
        Route::post('/pets/{pet}/feedings', [FeedingLogController::class, 'store']);
        Route::patch('/pets/{pet}/feedings/{feedingLog}', [FeedingLogController::class, 'update']);
        Route::delete('/pets/{pet}/feedings/{feedingLog}', [FeedingLogController::class, 'destroy']);

        Route::get('/pets/{pet}/weights', [WeightLogController::class, 'index']);
        Route::post('/pets/{pet}/weights', [WeightLogController::class, 'store']);
        Route::patch('/pets/{pet}/weights/{weightLog}', [WeightLogController::class, 'update']);
        Route::delete('/pets/{pet}/weights/{weightLog}', [WeightLogController::class, 'destroy']);

        Route::get('/pets/{pet}/activities', [ActivityLogController::class, 'index']);
        Route::post('/pets/{pet}/activities', [ActivityLogController::class, 'store']);
        Route::patch('/pets/{pet}/activities/{activityLog}', [ActivityLogController::class, 'update']);
        Route::delete('/pets/{pet}/activities/{activityLog}', [ActivityLogController::class, 'destroy']);

        Route::get('/conversations', [ConversationController::class, 'index']);
        Route::post('/conversations', [ConversationController::class, 'store']);
        Route::get('/conversations/{conversation}/messages', [ConversationController::class, 'messages']);
        Route::post('/conversations/{conversation}/messages', [ConversationController::class, 'storeMessage']);

        Route::get('/reminders', [ReminderController::class, 'index']);
        Route::post('/reminders', [ReminderController::class, 'store']);
        Route::put('/reminders/{reminder}/complete', [ReminderController::class, 'complete']);

        Route::get('/veterinarians/nearby', [VeterinarianController::class, 'nearby']);

        Route::post('/pets/{pet}/ai-chat', [AiChatController::class, 'chat']);
        Route::get('/pets/{pet}/ai-suggestions', [AiChatController::class, 'quickSuggestions']);

        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
        Route::put('/notifications/{id}/read', [NotificationController::class, 'markRead']);
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead']);
    });
});
