<?php
include_once 'config/database.php';
include_once 'models/perpus.php';

class PerpusController {
    private $perpus;

    public function __construct() {
        $database = new Database();
        $this->perpus = new Perpus($database->getConnection());
    }

    public function index() {
        $data = $this->perpus->readAll();
        include 'views/perpus/list.php';
    }

    public function create() {
        if ($_POST) {
            $this->perpus->create($_POST);
            header("Location: index.php");
        }
        include 'views/perpus/form.php'; // Kita gunakan satu form untuk Add & Edit
    }

    public function edit($id) {
        $item = $this->perpus->readOne($id);
        if ($_POST) {
            $this->perpus->update($id, $_POST);
            header("Location: index.php");
        }
        include 'views/perpus/form.php';
    }

    public function delete($id) {
        $this->perpus->delete($id);
        header("Location: index.php");
    }
}