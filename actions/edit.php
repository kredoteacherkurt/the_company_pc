<?php
session_start();
require_once "../classes/User.php";

$user = new User();

$user->edit($_POST);
