<?php

class Home extends Controller
{
	public function index()
	{
		require_auth(); // PROTECT THIS ROUTE

		$client = new Client();

		// INSERT TEST
		$client->insert([
			'fullname'    => 'Mary Phiri',
			'phone'       => '0888123456',
			'email'       => 'mary@email.com',
			'national_id' => 'MW987654'
		]);

		// FETCH TEST
		$rows = $client->findAll();

		echo "<pre>";
		print_r($rows);
		die;
	}
}
