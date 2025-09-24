<?php
namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller {
    public function index() {
        $featured = [
            ['name' => 'Modern Sofa', 'price' => 450000],
            ['name' => 'Walnut Coffee Table', 'price' => 120000]
        ];
        $this->view('home', ['featured' => $featured]);
    }
}
?>