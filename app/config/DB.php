<?php

namespace App\config;

use App\models\PostModel;
use App\models\HomeModel;
use App\models\ServiceModel;
use App\models\ContactsModel;

class DB
{
	public static function posts()
	{
		$postModel = new PostModel();
		return $postModel->getAllPosts();
	}

	public static function post($id)
	{
		$postModel = new PostModel();
		return $postModel->getPostById($id);
	}

	public static function homeData()
	{
		$homeModel = new HomeModel();
		return $homeModel->getContent();
	}

	public static function serviceData()
	{
		$serviceModel = new ServiceModel();
		return $serviceModel->getContent();
	}

	public static function contactsData()
	{
		$contactsModel = new ContactsModel();
		return $contactsModel->getContent();
	}
}