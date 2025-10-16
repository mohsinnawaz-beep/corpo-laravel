<?php

namespace Modules\Corporate\Http\Controllers;

use App\Models\MediaLogo;
use App\Models\News;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    public function index(){
        $news = News::select('id', 'title', 'filename', 'is_featured', 'created_at')->visibleToCorporate()->orderBy('is_featured', 'desc')->orderBy('sorting_order', 'desc')->get();
        $mediaLogos = MediaLogo::select('id', 'filename')->orderBy('sorting_order', 'desc')->visibleToCorporate()->get();

        return view('corporate::home-page.index', compact('news','mediaLogos'));
    }

    public function aboutUs(){
        return view('corporate::about-us.index');
    }

    public function services(){
        return view('corporate::services.index');
    }

    public function offSiteInmateMailScan(){
        return view('corporate::services.offsite-inmate-mail-scan');
    }

    public function mailManagementInvestigation(){
        return view('corporate::services.mail-management-investigation-software');
    }

    public function credentials(){
        return view('corporate::credentials.index');
    }

    public function chooseUs(){
        return view('corporate::choose-us.index');
    }

    public function search(){
        return view('corporate::search.index');
    }

    public function theFuture(){
        return view('corporate::future.index');
    }

    public function help(){
        return view('corporate::help.index');
    }

    public function contact(){
        return view('corporate::contact.index');
    }
}
