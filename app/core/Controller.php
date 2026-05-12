<?php

class Controller {
    public function view($file, $data = []) {
        extract($data);
        require_once __DIR__ . "/../../app/Views/$file.php";
        
    }
}

?>