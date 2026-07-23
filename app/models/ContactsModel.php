<?php 

namespace App\models;

class ContactsModel
{	

	public function getContent()
	{
		// Здесь мы просто сэмулируем реальные данные.

		$content = '<p>г.&nbsp;Городской, ул.&nbsp;Уличная, 1234</p>
		<p>E-mail: <a href="mailto:tram-pam-pam@pampushka.gnu">tram-pam-pam@pampushka.gnu</a></p>';		
		
		return $content;

	}

}