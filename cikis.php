<?php
require 'ortak.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { $_SESSION = []; session_destroy(); }
git('index.php');
