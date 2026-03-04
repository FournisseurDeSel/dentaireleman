<?php

namespace App\Http\Controllers;

use App\Services\ContentService;

class PageController extends Controller
{
    public function __construct(
        private ContentService $content
    ) {}

    public function home()
    {
        return view('pages.home', [
            'page' => $this->content->getPage('accueil'),
            'services' => $this->content->getServices(6),
            'team' => $this->content->getTeamMembers(3),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'page' => $this->content->getPage('cabinet'),
            'team' => $this->content->getTeamMembers(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
