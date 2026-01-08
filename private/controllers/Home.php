<?php

class Home extends Controller
{
	public function index()
	{
		require_auth(); // PROTECT THIS ROUTE

		$client = new Client();



		// FETCH TEST
		//$rows = $client->findAll();
		$this->view('home');
	}
}
