<?php 

namespace App\models;

class PostModel
{
	private $posts = [
		['id' => 1, 'title' => 'First post', 'body' => 'First post body sample content'],
		['id' => 2, 'title' => 'Second post', 'body' => 'Second post body sample content'],
		['id' => 3, 'title' => 'Third post', 'body' => 'Third post body sample content'],
		['id' => 4, 'title' => 'Fourth post', 'body' => 'Fourth post body sample content'],
		['id' => 5, 'title' => 'Fifth post', 'body' => 'Fifth post body sample content'],
		['id' => 6, 'title' => 'Sixth post', 'body' => 'Sixth post body sample content'],
		['id' => 7, 'title' => 'Seventh post', 'body' => 'Seventh post body sample content'],
		['id' => 8, 'title' => 'Eighth post', 'body' => 'Eighth post body sample content'],
		['id' => 9, 'title' => 'Ninth post', 'body' => 'Ninth post body sample content'],
		['id' => 10, 'title' => 'Tenth post', 'body' => 'Tenth post body sample content']
	];

	public function fetchData($endpoint)
	{
		$responce = file_get_contents("https://jsonplaceholder.typicode.com/$endpoint?_limit=10");

		if($response)
		{
			return json_decode($response, true);
		}
		else
		{
			$endpoint_arr = explode('/', $endpoint);
			if(isset($endpoint_arr[1]))
			{				
				return $this->posts[$endpoint_arr[1] - 1];
			}
			else
			{
				return $this->posts;	
			}
			
		}

	}

	public function getAllPosts()
	{
		return $this->fetchData("posts");
	}

	public function getPostById($id)
	{
		return $this->fetchData("posts/$id");
		
	}

}