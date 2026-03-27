<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

	public function test()
	{
	    $data = [
	        'title' => 'Test Page',
	        'page_title' => 'Bootstrap is Ready!'
	    ];
	    return view('test_view', $data);
	}
}
