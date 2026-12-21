<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BadgeManagementController;
use App\Http\Controllers\Admin\CertificateManagementController;
use App\Http\Controllers\Admin\GameContentManagementController;
use App\Http\Controllers\Admin\GameEngineManagementController;
use App\Http\Controllers\Admin\GameManagementController;
use App\Http\Controllers\Admin\HomepageContentController;
use App\Http\Controllers\Admin\AIManagementController;
use App\Http\Controllers\Admin\LeaderboardManagementController;
use App\Http\Controllers\Admin\LearningMaterialManagementController;
use App\Http\Controllers\Admin\LearningTaskManagementController;
use App\Http\Controllers\Admin\ProjectChallengeManagementController;
use App\Http\Controllers\Admin\RewardManagementController;
use App\Http\Controllers\Admin\StudentManagementController;
use App\Http\Controllers\Admin\TopicManagementController;
use App\Http\Controllers\AdminGameController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\QuestController;
use App\Http\Controllers\StudentBadgeController;
use App\Http\Controllers\StudentCertificateController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentGameController;
use App\Http\Controllers\StudentLeaderboardController;
use App\Http\Controllers\StudentLearningMaterialController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentProgressController;
use App\Http\Controllers\StudentProjectChallengeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentHelpChatController;
use App\Http\Controllers\StudentFeedbackController;
use App\Http\Controllers\Admin\FeedbackManagementController;
use App\Models\Task;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomepageController::class, 'show'])->name('home');

// Registration
Route::get('/student/register', [UserController::class, 'registration'])->name('user.register');
Route::post('/student/register', [UserController::class, 'registerUser'])->name('register-user');

// Login
Route::get('/student/login', [UserController::class, 'login'])->name('login');
Route::post('/student/login', [UserController::class, 'loginUser'])->name('login-user');

// Dashboard
Route::middleware([
    'auth:student',
    'cache.headers:private;no_store;no_cache;must_revalidate',
])->group(function () {

    // Dashboard
    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
        ->name('student.dashboard');

    Route::get('/student/quests/{id}', [QuestController::class, 'show'])
        ->name('student.quest.show');

    Route::get('/student/quests/{id}/quiz', [QuestController::class, 'quiz'])
        ->name('student.quest.quiz');

    Route::post('/student/quests/{id}/quiz', [QuestController::class, 'submit'])
        ->name('student.quest.submit');

    Route::get('/student/quest-attempts/{attemptId}', [QuestController::class, 'result'])
        ->name('student.quest.result');

    Route::get('/student/certificates', [StudentCertificateController::class, 'index'])
        ->name('student.certificates.index');

    Route::get('/student/certificates/{certificateId}', [StudentCertificateController::class, 'show'])
        ->name('student.certificates.show');

    // Old dashboard chat card: same improved helper, so the existing view keeps workingI
    Route::post('/student/ai-recommendations/chat', [StudentDashboardController::class, 'chat'])
        ->middleware('throttle:12,1')
        ->name('student.ai-recommendations.chat');

    // Floating help chatbot (all student pages)
    Route::post('/student/help-chat', [StudentHelpChatController::class, 'send'])
        ->middleware('throttle:20,1')
        ->name('student.help-chat');

    // Profile
    Route::get('/student/profile', [StudentProfileController::class, 'edit'])
        ->name('student.profile');

    // Update Profile
    Route::put('/student/profile', [StudentProfileController::class, 'update'])
        ->name('student.profile.update');

    Route::put('/student/profile/password', [StudentProfileController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('student.profile.password.update');

    // Delete Picture
    Route::delete('/student/profile/picture', [StudentProfileController::class, 'deletePicture'])
        ->name('student.profile.picture.delete');

    // Game Play
    Route::get('/student/game/{task}', [StudentGameController::class, 'play'])
        ->name('student.game.play');

    // Game complete
    Route::post('/student/game/{task}/complete', [StudentGameController::class, 'complete'])
        ->name('student.game.complete');

    // Badge
    Route::get('/student/badges', [StudentBadgeController::class, 'index'])
        ->name('student.badges');

    // Student Progress
    Route::get('/student/progress', [StudentProgressController::class, 'index'])
        ->name('student.progress');

    Route::get('/student/leaderboard', [StudentLeaderboardController::class, 'index'])
        ->name('student.leaderboard');

    // View Learning Materials
    Route::get('/student/learning-materials', [StudentLearningMaterialController::class, 'index'])
        ->name('student.learning-materials.index');

    Route::get('/student/learning-materials/{learningMaterial}', [StudentLearningMaterialController::class, 'show'])
        ->name('student.learning-materials.show');

    Route::post(
        '/student/learning-materials/{learningMaterial}/complete',
        [StudentLearningMaterialController::class, 'complete']
    )->middleware('throttle:6,1')->name('student.learning-materials.complete');

    Route::post(
        '/student/learning-materials/{learningMaterial}/quiz/generate',
        [StudentLearningMaterialController::class, 'generateQuiz']
    )->middleware('throttle:6,1')->name('student.learning-materials.quiz.generate');

    Route::post(
        '/student/learning-materials/{learningMaterial}/quiz',
        [StudentLearningMaterialController::class, 'submitQuiz']
    )->name('student.learning-materials.quiz.submit');

    Route::get('/student/project-challenges/{projectChallenge}', [StudentProjectChallengeController::class, 'show'])
        ->name('student.project-challenges.show');

    Route::post('/student/project-challenges/{projectChallenge}/submissions', [StudentProjectChallengeController::class, 'submit'])
        ->middleware('throttle:6,1')
        ->name('student.project-challenges.submit');

    // Feedback
    Route::get('/student/feedback', [StudentFeedbackController::class, 'index'])
        ->name('student.feedback');

    Route::post('/student/feedback', [StudentFeedbackController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('student.feedback.store');

    Route::delete('/student/feedback/{feedback}', [StudentFeedbackController::class, 'destroy'])
        ->name('student.feedback.destroy');
});
// Logout
Route::post('/student/logout', [UserController::class, 'logoutUser'])->name('logout-user');





// ADMIN AUTHENTICATION
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');


// ===============================
// ADMIN PANEL
// ===============================

Route::middleware([
    'admin',
    'cache.headers:private;no_store;no_cache;must_revalidate',
])->prefix('admin')->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/homepage', [HomepageContentController::class, 'edit'])
        ->name('admin.homepage.edit');

    Route::put('/homepage', [HomepageContentController::class, 'update'])
        ->name('admin.homepage.update');

    Route::get('/ai/reports', [AIManagementController::class, 'reports'])
        ->name('admin.ai.reports');

    Route::put('/ai/verification-rules', [AIManagementController::class, 'updateRules'])
        ->name('admin.ai.rules.update');

    // Dashboard er students page
    Route::get('/students', [StudentManagementController::class, 'index'])
        ->name('admin.students.index');

    // Dashboard er students er view button
    Route::get('/students/{student}', [StudentManagementController::class, 'show'])
        ->name('admin.students.show');

    Route::get('/student-progress', [StudentManagementController::class, 'progressIndex'])
        ->name('admin.student-progress.index');

    Route::get('/certificates', [CertificateManagementController::class, 'index'])
        ->name('admin.certificates.index');

    Route::post('/certificates/attempts/{attempt}/issue', [CertificateManagementController::class, 'issue'])
        ->name('admin.certificates.issue');

    Route::post('/certificates/{certificate}/approve', [CertificateManagementController::class, 'approve'])
        ->name('admin.certificates.approve');

    Route::post('/certificates/{certificate}/revoke', [CertificateManagementController::class, 'revoke'])
        ->name('admin.certificates.revoke');

    // Dashboard e games section open
    Route::get('/games', [GameManagementController::class, 'index'])
        ->name('admin.games.index');

    // Game create
    Route::get('/games/create', [GameManagementController::class, 'create'])
        ->name('admin.games.create');

    // Dashboard e games section view button
    Route::get('/games/{game}', [GameManagementController::class, 'show'])
        ->name('admin.games.show');

    //
    Route::post('/games', [GameManagementController::class, 'store'])
        ->name('admin.games.store');

    // Edit game
    Route::get('/games/{game}/edit', [GameManagementController::class, 'edit'])
        ->name('admin.games.edit');

    // Update game
    Route::put('/games/{game}', [GameManagementController::class, 'update'])
        ->name('admin.games.update');

    // Delete game
    Route::delete('/games/{game}', [GameManagementController::class, 'destroy'])
        ->name('admin.games.destroy');

    // Task view
    Route::get('/tasks', [LearningTaskManagementController::class, 'index'])
        ->name('admin.tasks.index');

    // Task show
    Route::get('/tasks/{task}', [LearningTaskManagementController::class, 'show'])
        ->name('admin.tasks.show');

    Route::put('/tasks/{task}/review', [LearningTaskManagementController::class, 'review'])
        ->name('admin.tasks.review');

    Route::post('/tasks/{task}/reject', [LearningTaskManagementController::class, 'reject'])
        ->name('admin.tasks.reject');

    Route::get('/project-challenges', [ProjectChallengeManagementController::class, 'index'])
        ->name('admin.project-challenges.index');

    Route::get('/project-challenges/{projectChallenge}', [ProjectChallengeManagementController::class, 'show'])
        ->name('admin.project-challenges.show');

    Route::put('/project-challenges/{projectChallenge}/review', [ProjectChallengeManagementController::class, 'review'])
        ->name('admin.project-challenges.review');

    Route::put(
        '/project-challenges/{projectChallenge}/submissions/{submission}/review',
        [ProjectChallengeManagementController::class, 'reviewSubmission']
    )->name('admin.project-challenges.submissions.review');

    // Game engine
    Route::get('/engines', [GameEngineManagementController::class, 'index'])
        ->name('admin.engines.index');

    Route::get('/engines/{gameType}', [GameEngineManagementController::class, 'show'])
        ->name('admin.engines.show');

    // Game content
    Route::get('/game-content', [GameContentManagementController::class, 'index'])
        ->name('admin.game-content.index');

    Route::get('/game-content/{game}', [GameContentManagementController::class, 'show'])
        ->name('admin.game-content.show');

    // xp & Rewards
    Route::get('/rewards', [RewardManagementController::class, 'index'])
        ->name('admin.rewards.index');

    Route::get('/leaderboard', [LeaderboardManagementController::class, 'index'])
        ->name('admin.leaderboard.index');

    Route::post('/leaderboard/{student}/adjustments', [LeaderboardManagementController::class, 'adjustXp'])
        ->name('admin.leaderboard.xp.adjust');

    // Badges Management
    Route::get('/badges', [BadgeManagementController::class, 'index'])
        ->name('admin.badges.index');

    Route::get('/badges/create', [BadgeManagementController::class, 'create'])
        ->name('admin.badges.create');

    Route::post('/badges', [BadgeManagementController::class, 'store'])
        ->name('admin.badges.store');

    Route::get('/badges/{badge}/edit', [BadgeManagementController::class, 'edit'])
        ->name('admin.badges.edit');

    Route::put('/badges/{badge}', [BadgeManagementController::class, 'update'])
        ->name('admin.badges.update');

    Route::delete('/badges/{badge}', [BadgeManagementController::class, 'destroy'])
        ->name('admin.badges.destroy');

    // Learning Content Management
    Route::get('/learning-materials', [LearningMaterialManagementController::class, 'index'])
        ->name('admin.learning-materials.index');

    Route::get('/learning-materials/create', [LearningMaterialManagementController::class, 'create'])
        ->name('admin.learning-materials.create');

    Route::post('/learning-materials', [LearningMaterialManagementController::class, 'store'])
        ->name('admin.learning-materials.store');

    Route::get('/learning-materials/{learningMaterial}/edit', [LearningMaterialManagementController::class, 'edit'])
        ->name('admin.learning-materials.edit');

    Route::put('/learning-materials/{learningMaterial}', [LearningMaterialManagementController::class, 'update'])
        ->name('admin.learning-materials.update');

    Route::delete('/learning-materials/{learningMaterial}', [LearningMaterialManagementController::class, 'destroy'])
        ->name('admin.learning-materials.destroy');

    // Topics Management
    Route::get('/topics', [TopicManagementController::class, 'index'])
        ->name('admin.topics.index');

    Route::get('/topics/create', [TopicManagementController::class, 'create'])
        ->name('admin.topics.create');

    Route::post('/topics', [TopicManagementController::class, 'store'])
        ->name('admin.topics.store');

    Route::get('/topics/{topic}/edit', [TopicManagementController::class, 'edit'])
        ->name('admin.topics.edit');

    Route::put('/topics/{topic}', [TopicManagementController::class, 'update'])
        ->name('admin.topics.update');

    Route::delete('/topics/{topic}', [TopicManagementController::class, 'destroy'])
        ->name('admin.topics.destroy');

    // Feedback
    Route::get('/feedback', [FeedbackManagementController::class, 'index'])
        ->name('admin.feedback.index');

    Route::put('/feedback/{feedback}/read', [FeedbackManagementController::class, 'markRead'])
        ->name('admin.feedback.read');

    Route::delete('/feedback/{feedback}', [FeedbackManagementController::class, 'destroy'])
        ->name('admin.feedback.destroy');
});
