<?php

class Home extends Controller
{
	public function index()
	{
		require_auth(); // PROTECT THIS ROUTE




		// FETCH TEST
		//$rows = $client->findAll();
		$this->view('home');
	}
}
