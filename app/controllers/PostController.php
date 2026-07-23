<?php

namespace App\controllers;

use App\core\Controller;

class PostController extends Controller {
	public function index()
	{
		$this->view->render('posts/index.phtml', 'template.phtml');
	}

	public function show($payload)
	{
		$this->view->render('posts/show.phtml', 'template.phtml', $payload[0]);
	}
}