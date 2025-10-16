<?php

namespace Modules\Corporate\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Yajra\DataTables\DataTables;

class NewsController extends Controller
{
    public function index()
    {
        return view('corporate::news.index');
    }

    public function showList(Request $request) {
        $news = News::query()->select('id', 'filename', 'title', 'is_featured', 'created_at')->visibleToCorporate()->orderBy('is_featured', 'desc')->orderBy('sorting_order', 'desc');
        $searchTerm = $request->search_term;
        if ($searchTerm) {
            $news->where(function ($q) use ($searchTerm) {
                $q->searchLike(['title'], $searchTerm);
            });
        }

        return DataTables::of($news)
            ->addColumn('news_card', function ($newsInfo) {// Or dynamic based on your logic
                return view('corporate::partials.news-card', compact('newsInfo'));
        })->make(true);

    }

    public function getDetail(Request $request) {
        $news = News::select('id', 'filename', 'title', 'reference_link', 'content', 'is_featured', 'created_at')->visibleToCorporate()->find($request->id);
        if ($news) {
            return view('corporate::news.partials.detail', compact('news'));
        } else {
            return redirect(route('corporate.news.index'))->withError('News not found.');
        }
    }
}

