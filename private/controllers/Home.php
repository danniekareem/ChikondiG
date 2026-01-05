<?php

/**
 * home controller
 */
class Home extends Controller
{

	function index()
	{
		// code...
		//$user = $this->load_model('User');

		$user = new User();
		//$data = $user->where('firstname','john');


		$data = $user->findAll();

		$this->view('home', ['rows' => $data]);
	}
}
