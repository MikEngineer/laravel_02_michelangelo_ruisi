<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{

    public $arrayTeachers = [
        ["id" => 1, "name" => "Pinco", "surname" => "Pallino"],
        ["id" => 2, "name" => "Tizio", "surname" => "Caio"],
        ["id" => 3, "name" => "Sempronio", "surname" => "Tal"],
        ["id" => 4, "name" => "Amerigo", "surname" => "Dei Tali"],
        ["id" => 5, "name" => "Ulisse", "surname" => "Nessuno"]
    ];

    public $arrayServices = [
        ["id" => 1, "name" => "Lezione HTML", "price" =>"100 €"],
        ["id" => 2, "name" => "Lezione CSS", "price" =>"200 €"],
        ["id" => 3, "name" => "Lezione JS", "price" =>"300 €"],
        ["id" => 4, "name" => "Lezione PHP", "price" =>"400 €"],
        ["id" => 5, "name" => "Lezione Laravel", "price" =>"500 €"]
    ];

    public function homepage() {
        return view('welcome');
    }

    public function aboutUs() {
        return view('aboutUs', ['teachers' => $this->arrayTeachers]);
    }

    public function services() {
        return view('services', ['services' => $this->arrayServices]);
    }

    public function detail($name) {
        foreach ($this->arrayServices as $service) {
            if($name == $service['name']){
                return view('services-detail', ['service'=>$service]);
            }
        }
    }


}
