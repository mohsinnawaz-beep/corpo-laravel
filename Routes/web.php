 <?php

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;

Route::domain(Config::get('app.corporate_url'))->name('corporate.')->group(function() {
    Route::get('legal', function () {
        return view('corporate::legal-terms-of-use.legal-terms-of-use');
    })->name('legal.terms.of.use');

    Route::get('/', 'HomeController@index')->name('home-page');
    Route::get('/about-us', 'HomeController@aboutUs')->name('about-us');

    Route::get('/services', 'HomeController@services')->name('services');
    Route::get('/services/offsite-inmate-mail-scan', 'HomeController@offSiteInmateMailScan')->name('services.offsite-inmate-mail-scan');
    Route::get('/services/mail-management-investigation-software', 'HomeController@mailManagementInvestigation')->name('services.mail-management-investigation-software');

    Route::get('/credentials', 'HomeController@credentials')->name('credentials');
    Route::get('/choose-us', 'HomeController@chooseUs')->name('choose-us');
    Route::get('/search', 'HomeController@search')->name('search');
    Route::get('/the-future', 'HomeController@theFuture')->name('the-future');

    Route::group(['prefix' => 'help-topics', 'as' => 'help-center.help-topics.'], function () {
        Route::get('/', 'HelpTopicController@index')->name('index');
        Route::get('/search', 'HelpTopicController@search')->name('search');
        Route::get('/show/{id}', 'HelpTopicController@show')->name('show');
    });
    Route::group(['prefix' => 'contact-us', 'as' => 'help-center.contact-us.'], function () {
        Route::get('/','ContactUsController@index')->name('index');
        Route::post('/send-email','ContactUsController@sendEmail')->name('send.email')->middleware(ProtectAgainstSpam::class);
    });

    /** -------------------------------------- NEWS ROUTES ------------------------------------------ */
    Route::group(['prefix' => 'news', 'as' => 'news.'], function () {
        Route::get('/', 'NewsController@index')->name('index');
        Route::get('/list', 'NewsController@showList')->name('list');
        Route::get('/get-detail/{id}', 'NewsController@getDetail')->name('get.detail');
    });

});
