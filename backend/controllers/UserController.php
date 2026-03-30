<?php

require_once "../models/User.php";

class UserController {
    private $user;
    public function __construct($db){
        $this->user = new User($db);
    }
    public function index() {
        return $this->user->getAll();
    }
    public function store($data) {
        return $this->user->create($data['name'], $data['email']);
    }

    public function destroy($id) {
        return $this->user->delete($id);
    }
}
?>