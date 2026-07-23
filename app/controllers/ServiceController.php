<?php

namespace App\controllers;

use App\core\Controller;

class ServiceController extends Controller {

	public function index()
	{	
		$this->view->render('service/index.phtml', 'template.phtml');
	}
}