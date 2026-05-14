<?php

class Connection{
	public function connect(){
		$link = new PDO("mysql:host=localhost;dbname=evacfinder", "root", "", [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES => false,
		]);

		$link->exec("set names utf8");
		return $link;
	}
}