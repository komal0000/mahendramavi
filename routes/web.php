<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AssessmentController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\ExamSubjectController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PopupController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ManualController;
use App\Http\Controllers\Admin\TinyMceImageController;
use App\Http\Controllers\Admin\TinyMceLinkController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\AccountingController;
use App\Http\Controllers\Admin\AttendanceReportController;
use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\HouseController;
use App\Http\Controllers\Admin\IdCardController;
use App\Http\Controllers\Admin\McpTokenController;
use App\Http\Controllers\Admin\StudentAttendanceController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherAttendanceController as AdminTeacherAttendanceController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\CourseController as PublicCourseController;
use App\Http\Controllers\CalendarPreferenceController;
use App\Http\Controllers\Teacher\AttendanceController as TeacherAttendanceController;
use App\Http\Controllers\Teacher\ReportController as TeacherReportController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\McpController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     foreach (\App\Data::assesments as $key => $assement) {
//         # code...
//     }
// })->name('welcome');
Route::redirect('login', 'admin/login')->name('login');

Route::get('', [HomeController::class, 'index'])->name('home');
// Route::get('migrate', [HomeController::class, 'migrate'])->name('migrate');

Route::middleware('change')->group(function () {

    Route::get('image', [HomeController::class, 'image'])->name('image');
    Route::get('page/@{type}', [HomeController::class, 'pageType'])->name('page.type');
    Route::get('page/{id}', [HomeController::class, 'page'])->name('page');

    Route::get('galleries', [HomeController::class, 'galleryType'])->name('gallery.type');
    Route::get('gallery/{id}', [HomeController::class, 'gallery'])->name('gallery');

    Route::get('teams', [HomeController::class, 'teamType'])->name('team.type');
    Route::get('team/member/{id}', [HomeController::class, 'teamSingle'])->name('team.single');
    Route::get('team/{id}', [HomeController::class, 'team'])->name('team');

    Route::get('downloads', [HomeController::class, 'downloads'])->name('downloads');
    Route::get('contact', [HomeController::class, 'contact'])->name('contact');
    Route::post('contact', [HomeController::class, 'contact'])
        ->name('contact.submit')
        ->middleware('throttle:10,1');

    Route::get('events', [HomeController::class, 'events'])->name('events');
    Route::get('event/{id}', [HomeController::class, 'event'])->name('event');
    Route::get('faq/{faq}', [HomeController::class, 'faq'])->name('faq');

    // Pretty URLs like Arniko (/achievements, /alumni) for page-type listings.
    Route::get('achievements', fn () => app(HomeController::class)->pageType('ach'))->name('achievements');
    Route::get('alumni', fn () => app(HomeController::class)->pageType('alumni'))->name('alumni');
    Route::get('alumni/load', [HomeController::class, 'alumniLoad'])->name('alumni.load');

    // Courses (Eduka-style module with its own tables).
    Route::get('courses', [PublicCourseController::class, 'index'])->name('courses');
    Route::get('course/{slug}', [PublicCourseController::class, 'show'])->name('course.show');
});


Route::prefix('student')->name('student.')->group(function () {
    Route::match(['GET', 'POST'], 'info', [StudentDashboardController::class, 'info'])->name('info');
    Route::match(['GET', 'POST'], '/@{email}', [StudentDashboardController::class, 'show'])->name('show');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'login'])->name('login');
        Route::post('login', [AuthController::class, 'login'])
            ->name('login.submit')
            ->middleware('throttle:10,1');
    });
    Route::middleware(['auth', 'role:1', 'audit'])->group(function () {

        Route::prefix('dashboard')->name('dashboard.')->group(function () {
            if (config('app.all', false)) {
                Route::match(['GET', 'POST'], '', [DashboardController::class, 'index_old'])->name('index');
            } else {
                Route::match(['GET', 'POST'], '', [DashboardController::class, 'index'])->name('index');
            }
        });
        route::match(['GET', 'POST'], 'email', [AuthController::class, 'email'])->name('email');
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('', [ProfileController::class, 'index'])->name('index');
            Route::post('update', [ProfileController::class, 'update'])->name('update');
            Route::post('password', [ProfileController::class, 'password'])->name('password');
            Route::get('activity', [ProfileController::class, 'activity'])->name('activity');
        });
        Route::prefix('manual')->name('manual.')->group(function () {
            Route::get('', [ManualController::class, 'index'])->name('index');
            Route::get('{section}', [ManualController::class, 'show'])->name('show');
        });
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::post('tinymce/image-upload', [TinyMceImageController::class, 'store'])
            ->name('tinymce.image-upload')
            ->middleware('throttle:60,1');
        Route::get('tinymce/links', [TinyMceLinkController::class, 'index'])
            ->name('tinymce.links')
            ->middleware('throttle:120,1');
        Route::prefix('student')->name('student.')->group(function () {
            Route::match(['get', 'post'], 'add', [StudentController::class, 'add'])->name('add');
            Route::match(['get', 'post'], 'update', [StudentController::class, 'update'])->name('update');
            Route::match(['get', 'post'], 'detail', [StudentController::class, 'detail'])->name('detail');
            Route::match(['get', 'post'], '', [StudentController::class, 'index'])->name('index');
            Route::match(['get', 'post'], 'approve', [StudentController::class, 'approve'])->name('approve');
            Route::post('reject', [StudentController::class, 'reject'])->name('reject');
            Route::post('accept', [StudentController::class, 'accept'])->name('accept');
            Route::prefix('attendance')->name('attendance.')->group(function () {
                Route::match(['get', 'post'], 'add', [StudentAttendanceController::class, 'add'])->name('add');
                Route::match(['get', 'post'], 'update', [StudentAttendanceController::class, 'update'])->name('update');
                Route::match(['get', 'post'], '', [StudentAttendanceController::class, 'index'])->name('index');
            });

            Route::match(['GET', 'POST'], 'massinsert', [StudentController::class, 'massinsert'])->name('massinsert');
            Route::match(['GET', 'POST'], 'mass-add', [StudentController::class, 'massAdd'])->name('mass-add');
        });

        Route::prefix('page')->name('page.')->group(function () {
            Route::get('@{type}', [PageController::class, 'index'])->name('index');
            Route::match(['get', 'post'], 'add/@{type}', [PageController::class, 'add'])->name('add');
            Route::match(['get', 'post'], 'edit/{page}', [PageController::class, 'edit'])->name('edit');
            Route::match(['get', 'post'], 'del/{page}', [PageController::class, 'del'])->name('del');
            Route::match(['get', 'post'], 'delDoc', [PageController::class, 'delDoc'])->name('delDoc');
        });
        Route::prefix('event')->name('event.')->group(function () {
            Route::get('', [EventController::class, 'index'])->name('index');
            Route::match(['get', 'post'], 'add/', [EventController::class, 'add'])->name('add');
            Route::match(['get', 'post'], 'edit/{event}', [EventController::class, 'edit'])->name('edit');
            Route::match(['get', 'post'], 'del/{event}', [EventController::class, 'del'])->name('del');
        });
        Route::prefix('download')->name('download.')->group(function () {
            Route::prefix('type')->name('type.')->group(function () {
                Route::get('', [DownloadController::class, 'indexType'])->name('index');
                Route::match(['get', 'post'], 'add', [DownloadController::class, 'addType'])->name('add');
                Route::match(['get', 'post'], 'edit/{type}', [DownloadController::class, 'editType'])->name('edit');
                Route::match(['get', 'post'], 'del/{type}', [DownloadController::class, 'delType'])->name('del');
            });
            Route::get('manage/{type}', [DownloadController::class, 'index'])->name('index');
            Route::match(['get', 'post'], 'add/', [DownloadController::class, 'add'])->name('add');
            Route::match(['get', 'post'], 'del/{download}', [DownloadController::class, 'del'])->name('del');
        });
        Route::prefix('team')->name('team.')->group(function () {
            Route::prefix('type')->name('type.')->group(function () {
                Route::get('', [TeamController::class, 'indexType'])->name('index');
                Route::match(['get', 'post'], 'add', [TeamController::class, 'addType'])->name('add');
                Route::match(['get', 'post'], 'edit/{type}', [TeamController::class, 'editType'])->name('edit');
                Route::match(['get', 'post'], 'del/{type}', [TeamController::class, 'delType'])->name('del');
            });
            Route::get('manage/{type}', [TeamController::class, 'index'])->name('index');
            Route::match(['get', 'post'], 'add/@{type}', [TeamController::class, 'add'])->name('add');
            Route::match(['get', 'post'], 'del/{team}', [TeamController::class, 'del'])->name('del');
            Route::match(['get', 'post'], 'edit/{team}', [TeamController::class, 'edit'])->name('edit');
        });
        Route::prefix('setting')->name('setting.')->group(function () {
            Route::match(['GET', 'POST'], '@{type}', [AdminSettingController::class, 'index'])->name('index');
            Route::match(['GET', 'POST'], '/homepage', [AdminSettingController::class, 'homepage'])->name('homepage');
            Route::match(['GET', 'POST'], '/contact', [AdminSettingController::class, 'contact'])->name('contact');
            Route::match(['GET', 'POST'], '/meta', [AdminSettingController::class, 'meta'])->name('meta');

            Route::prefix('slider')->name('slider.')->group(function () {
                Route::get('', [SliderController::class, 'index'])->name('index');
                Route::match(['get', 'post'], 'add', [SliderController::class, 'add'])->name('add');
                Route::match(['get', 'post'], 'edit/{slider}', [SliderController::class, 'edit'])->name('edit');
                Route::match(['get', 'post'], 'del/{slider}', [SliderController::class, 'del'])->name('del');
            });
            Route::prefix('popup')->name('popup.')->group(function () {
                Route::get('', [PopupController::class, 'index'])->name('index');
                Route::match(['get', 'post'], 'add', [PopupController::class, 'add'])->name('add');
                Route::match(['get', 'post'], 'edit/{popup}', [PopupController::class, 'edit'])->name('edit');
                Route::match(['get', 'post'], 'del/{popup}', [PopupController::class, 'del'])->name('del');
                Route::match(['get', 'post'], 'status/{popup}/{status}', [PopupController::class, 'status'])->name('status');
            });

            Route::prefix('gallery')->name('gallery.')->group(function () {
                Route::prefix('type')->name('type.')->group(function () {
                    Route::get('', [GalleryController::class, 'indexType'])->name('index');
                    Route::match(['get', 'post'], 'add', [GalleryController::class, 'addType'])->name('add');
                    Route::match(['get', 'post'], 'edit/{type}', [GalleryController::class, 'editType'])->name('edit');
                    Route::match(['get', 'post'], 'del/{type}', [GalleryController::class, 'delType'])->name('del');
                });

                Route::get('manage/{type}', [GalleryController::class, 'index'])->name('index');
                Route::match(['get', 'post'], 'add', [GalleryController::class, 'add'])->name('add');
                // Route::match(['get', 'post'], 'edit/{gallery}', [GalleryController::class, 'edit'])->name('edit');
                Route::match(['get', 'post'], 'del/{gallery}', [GalleryController::class, 'del'])->name('del');
            });


            Route::prefix('footer')->name('footer.')->group(function () {
                Route::match(['GET', 'POST'], '', [FooterController::class, 'index'])->name('index');
            });
        });

        Route::prefix('menu')->name('menu.')->group(function () {
            Route::get('', [MenuController::class, 'index'])->name('index');
            Route::match(['get', 'post'], 'add/', [MenuController::class, 'add'])->name('add');
            Route::match(['get', 'post'], 'edit', [MenuController::class, 'edit'])->name('edit');
            Route::match(['get', 'post'], 'del', [MenuController::class, 'del'])->name('del');
        });

        Route::prefix('faq')->name('faq.')->group(function () {
            Route::get('', [FaqController::class, 'index'])->name('index');
            Route::match(['get', 'post'], 'add', [FaqController::class, 'add'])->name('add');
            Route::match(['get', 'post'], 'edit/{faq}', [FaqController::class, 'edit'])->name('edit');
            Route::match(['get', 'post'], 'del/{faq}', [FaqController::class, 'del'])->name('del');
        });


        Route::prefix('assessment')->name('assessment.')->group(function () {
            Route::match(['get', 'post'], 'add', [AssessmentController::class, 'add'])->name('add');
            Route::match(['get', 'post'], 'addPoint', [AssessmentController::class, 'addPoint'])->name('addPoint');
            Route::match(['get', 'post'], 'del', [AssessmentController::class, 'del'])->name('del');
            Route::match(['get', 'post'], 'update', [AssessmentController::class, 'update'])->name('update');
            Route::match(['get', 'post'], '', [AssessmentController::class, 'index'])->name('index');
            Route::match(['get', 'post'], 'manage', [AssessmentController::class, 'manage'])->name('manage');
        });





        Route::prefix('exam')->name('exam.')->group(function () {
            Route::match(['get', 'post'], 'add', [ExamController::class, 'add'])->name('add');
            Route::match(['get', 'post'], 'update/{exam}', [ExamController::class, 'update'])->name('update');
            Route::post('delete', [ExamController::class, 'delete'])->name('delete');
            Route::match(['get', 'post'], 'info/{id}', [ExamController::class, 'info'])->name('info');
            Route::match(['get', 'post'], '', [ExamController::class, 'index'])->name('index');
            Route::prefix('subject')->name('subject.')->group(function () {
                Route::match(['get', 'post'], 'add/{exam}', [ExamSubjectController::class, 'add'])->name('add');
                Route::match(['get', 'post'], 'update/{subject}', [ExamSubjectController::class, 'update'])->name('update');
                Route::post('del/{subject}', [ExamSubjectController::class, 'del'])->name('del');
                Route::match(['get', 'post'], 'delPartial/{partial}', [ExamSubjectController::class, 'delPartial'])->name('delPartial');
                // Route::post('delete',[ExamSubjectController::class,'delete'])->name('delete');
                // Route::match(['get', 'post'], 'info/{info}',[ExamSubjectController::class,'info'])->name('info');
                Route::match(['get', 'post'], 'mark/{subject}', [ExamSubjectController::class, 'mark'])->name('mark');
                Route::match(['get', 'post'], 'setup/{exam}', [ExamSubjectController::class, 'index'])->name('index');
            });
        });
        Route::prefix('setting')->name('setting.')->group(function () {
            Route::match(['GET', 'POST'], 'caste', [SettingController::class, 'caste'])->name('caste');
            Route::match(['GET', 'POST'], 'category', [SettingController::class, 'category'])->name('category');
            Route::match(['GET', 'POST'], 'religion', [SettingController::class, 'religion'])->name('religion');
            // Route::match(['GET', 'POST'], 'scheme', [SettingController::class, 'scheme'])->name('scheme');
            Route::prefix('academicyear')->name('academicyear.')->group(function () {
                route::get('', [AcademicYearController::class, 'index'])->name('index');
                route::post('add', [AcademicYearController::class, 'add'])->name('add');
                route::post('update', [AcademicYearController::class, 'update'])->name('update');
                route::post('delete', [AcademicYearController::class, 'delete'])->name('delete');
            });

            Route::prefix('level')->name('level.')->group(function () {
                route::get('', [LevelController::class, 'index'])->name('index');
                route::post('add', [LevelController::class, 'add'])->name('add');
                route::post('update', [LevelController::class, 'update'])->name('update');
                route::post('delete', [LevelController::class, 'delete'])->name('delete');
                route::get('section/{level}', [LevelController::class, 'section'])->name('section');
                route::post('sectionAdd', [LevelController::class, 'sectionAdd'])->name('sectionAdd');
                route::post('sectionUpdate', [LevelController::class, 'sectionUpdate'])->name('sectionUpdate');
                route::post('sectionDelete', [LevelController::class, 'sectionDelete'])->name('sectionDelete');
            });
        });
        Route::prefix('employee')->name('employee.')->group(function () {
            route::get('', [EmployeeController::class, 'index'])->name('index');
            route::match(['GET', 'POST'], 'add', [EmployeeController::class, 'add'])->name('add');
            route::match(['GET', 'POST'], 'update/{employee}', [EmployeeController::class, 'update'])->name('update');
            route::post('delete', [EmployeeController::class, 'delete'])->name('delete');
        });

        // School feature (env: school=true) — super admin (role=1) only;
        // controllers 404 when the flag is off.
        Route::prefix('teacher')->name('teacher.')->group(function () {
            route::get('', [TeacherController::class, 'index'])->name('index');
            route::match(['GET', 'POST'], 'add', [TeacherController::class, 'add'])->name('add');
            route::match(['GET', 'POST'], 'edit/{teacher}', [TeacherController::class, 'edit'])->name('edit');
            route::post('delete/{teacher}', [TeacherController::class, 'delete'])->name('delete');
        });
        Route::prefix('course')->name('course.')->group(function () {
            route::get('', [AdminCourseController::class, 'index'])->name('index');
            route::match(['GET', 'POST'], 'add', [AdminCourseController::class, 'add'])->name('add');
            route::match(['GET', 'POST'], 'edit/{course}', [AdminCourseController::class, 'edit'])->name('edit');
            route::post('delete/{course}', [AdminCourseController::class, 'delete'])->name('delete');
            Route::prefix('categories')->name('categories.')->group(function () {
                route::get('', [AdminCourseController::class, 'categories'])->name('index');
                route::match(['GET', 'POST'], 'add', [AdminCourseController::class, 'categoryAdd'])->name('add');
                route::match(['GET', 'POST'], 'edit/{category}', [AdminCourseController::class, 'categoryEdit'])->name('edit');
                route::post('delete/{category}', [AdminCourseController::class, 'categoryDelete'])->name('delete');
            });
        });
        Route::prefix('holiday')->name('holiday.')->group(function () {
            route::match(['GET', 'POST'], '', [HolidayController::class, 'index'])->name('index');
            route::post('delete/{holiday}', [HolidayController::class, 'delete'])->name('delete');
        });
        // Billing module (env: billing=true) — controllers 404 when off.
        Route::prefix('billing')->name('billing.')->group(function () {
            route::get('', [BillingController::class, 'index'])->name('index');
            route::get('structures', [BillingController::class, 'structures'])->name('structures');
            route::match(['GET', 'POST'], 'structures/add', [BillingController::class, 'structureForm'])->name('structures.add');
            route::match(['GET', 'POST'], 'structures/edit/{structure}', [BillingController::class, 'structureForm'])->name('structures.edit');
            route::get('schemes', [BillingController::class, 'schemes'])->name('schemes');
            route::match(['GET', 'POST'], 'schemes/add', [BillingController::class, 'schemeForm'])->name('schemes.add');
            route::match(['GET', 'POST'], 'schemes/edit/{scheme}', [BillingController::class, 'schemeForm'])->name('schemes.edit');
            route::get('discounts', [BillingController::class, 'discounts'])->name('discounts');
            route::post('discounts', [BillingController::class, 'saveDiscounts'])->name('discounts.save');
            route::match(['GET', 'POST'], 'generate', [BillingController::class, 'generateForm'])->name('generate.form');
            route::post('generate/run', [BillingController::class, 'generate'])->name('generate');
            route::get('payments', [BillingController::class, 'payments'])->name('payments');
            route::post('payments', [BillingController::class, 'storePayment'])->name('payments.store');
            route::get('receipt/{payment}', [BillingController::class, 'receipt'])->name('receipt');
            route::get('ledger', [BillingController::class, 'ledger'])->name('ledger');
            route::get('defaulters', [BillingController::class, 'defaulters'])->name('defaulters');
        });
        // Accounting module (env: accounting=true) — controllers 404 when off.
        Route::prefix('accounting')->name('accounting.')->group(function () {
            route::get('', [AccountingController::class, 'index'])->name('index');
            route::get('accounts', [AccountingController::class, 'accounts'])->name('accounts');
            route::match(['GET', 'POST'], 'accounts/add', [AccountingController::class, 'accountForm'])->name('accounts.add');
            route::match(['GET', 'POST'], 'accounts/edit/{account}', [AccountingController::class, 'accountForm'])->name('accounts.edit');
            route::post('accounts/delete/{account}', [AccountingController::class, 'deleteAccount'])->name('accounts.delete');
            route::get('parties', [AccountingController::class, 'parties'])->name('parties');
            route::match(['GET', 'POST'], 'parties/add', [AccountingController::class, 'partyForm'])->name('parties.add');
            route::match(['GET', 'POST'], 'parties/edit/{party}', [AccountingController::class, 'partyForm'])->name('parties.edit');
            route::post('parties/delete/{party}', [AccountingController::class, 'deleteParty'])->name('parties.delete');
            route::get('vouchers', [AccountingController::class, 'vouchers'])->name('vouchers');
            route::match(['GET', 'POST'], 'vouchers/add', [AccountingController::class, 'voucherForm'])->name('vouchers.add');
            route::get('vouchers/{voucher}', [AccountingController::class, 'voucherShow'])->name('vouchers.show');
            route::get('trial-balance', [AccountingController::class, 'trialBalance'])->name('trial-balance');
            route::get('ledger', [AccountingController::class, 'ledger'])->name('ledger');
            route::post('vouchers/{voucher}/reverse', [AccountingController::class, 'reverseVoucher'])->name('vouchers.reverse');
            route::get('statements/income-expenditure', [AccountingController::class, 'incomeExpenditure'])->name('statements.income-expenditure');
            route::get('statements/balance-sheet', [AccountingController::class, 'balanceSheet'])->name('statements.balance-sheet');
            route::get('statements/receipts-payments', [AccountingController::class, 'receiptsPayments'])->name('statements.receipts-payments');
            route::get('statements/day-book', [AccountingController::class, 'dayBook'])->name('statements.day-book');
            route::get('statements/party', [AccountingController::class, 'partyStatement'])->name('statements.party');
            route::get('statements/tax', [AccountingController::class, 'taxReport'])->name('statements.tax');
            route::get('statements/goswara', [AccountingController::class, 'goswara'])->name('statements.goswara');
            route::post('fiscal-years/close', [AccountingController::class, 'closeFiscalYear'])->name('fiscal-years.close');
            route::get('assets', [AccountingController::class, 'assets'])->name('assets');
            route::match(['GET', 'POST'], 'assets/add', [AccountingController::class, 'assetForm'])->name('assets.add');
            route::match(['GET', 'POST'], 'assets/edit/{asset}', [AccountingController::class, 'assetForm'])->name('assets.edit');
            route::post('assets/delete/{asset}', [AccountingController::class, 'deleteAsset'])->name('assets.delete');
        });
        Route::prefix('documents')->name('documents.')->group(function () {
            route::get('', [DocumentController::class, 'index'])->name('index');
            route::post('', [DocumentController::class, 'store'])->name('store');
            route::get('download/{document}', [DocumentController::class, 'download'])->name('download');
            route::get('thumbnail/{document}', [DocumentController::class, 'thumbnail'])->name('thumbnail');
            route::post('delete/{document}', [DocumentController::class, 'destroy'])->name('destroy');
        });
        Route::prefix('attendance-report')->name('attendance-report.')->group(function () {
            route::get('', [AttendanceReportController::class, 'index'])->name('index');
            route::get('export', [AttendanceReportController::class, 'export'])->name('export');
        });
        // Teacher attendance — separate page from student attendance.
        Route::prefix('teacher-attendance')->name('teacherattendance.')->group(function () {
            route::match(['GET', 'POST'], '', [AdminTeacherAttendanceController::class, 'index'])->name('index');
            route::post('add', [AdminTeacherAttendanceController::class, 'add'])->name('add');
        });
        // House System
        Route::prefix('house')->name('house.')->group(function () {
            Route::get('', [HouseController::class, 'index'])->name('index');
            Route::post('add', [HouseController::class, 'add'])->name('add');
            Route::post('update/{house}', [HouseController::class, 'update'])->name('update');
            Route::post('delete/{house}', [HouseController::class, 'delete'])->name('delete');
        });
        // ID Card Generator
        Route::prefix('id-cards')->name('id-cards.')->group(function () {
            Route::get('', [IdCardController::class, 'index'])->name('index');
            Route::post('templates/save', [IdCardController::class, 'saveTemplate'])->name('templates.save');
            Route::post('templates/delete/{template}', [IdCardController::class, 'deleteTemplate'])->name('templates.delete');
            Route::post('upload-asset', [IdCardController::class, 'uploadAsset'])->name('upload-asset');
            Route::post('students', [IdCardController::class, 'students'])->name('students');
            Route::get('print', [IdCardController::class, 'printView'])->name('print');
        });
        // MCP Tokens
        Route::prefix('mcp-tokens')->name('mcp-tokens.')->group(function () {
            Route::get('', [McpTokenController::class, 'index'])->name('index');
            Route::post('', [McpTokenController::class, 'store'])->name('store');
            Route::post('toggle/{token}', [McpTokenController::class, 'toggle'])->name('toggle');
            Route::post('delete/{token}', [McpTokenController::class, 'delete'])->name('delete');
        });
    });
});

// Token-gated MCP Server endpoint
Route::match(['GET', 'POST'], 'mcp', [McpController::class, 'handle'])
    ->name('mcp.handle')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// AD/BS calendar preference — super admin and teacher.
Route::middleware(['auth', 'role:1|3', 'audit'])->group(function () {
    Route::post('calendar/preference', [CalendarPreferenceController::class, 'update'])->name('calendar.preference');
});

// Teacher (role=3) area — own attendance + assigned classes only.
Route::prefix('teacher')->name('teacher.')->middleware(['auth', 'role:3', 'audit'])->group(function () {
    Route::get('dashboard', [TeacherAttendanceController::class, 'dashboard'])->name('dashboard');
    Route::get('my-attendance', [TeacherAttendanceController::class, 'myAttendance'])->name('my-attendance.index');
    Route::match(['GET', 'POST'], 'attendance', [TeacherAttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance/mine', [TeacherAttendanceController::class, 'saveMine'])->name('attendance.mine');
    Route::post('attendance/students', [TeacherAttendanceController::class, 'saveStudents'])->name('attendance.students');
    Route::get('report', [TeacherReportController::class, 'index'])->name('report.index');
    Route::get('report/export', [TeacherReportController::class, 'export'])->name('report.export');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});
