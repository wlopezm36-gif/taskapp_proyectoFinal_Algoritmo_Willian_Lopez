<?php

namespace App\Controllers;

class Articles extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        //$db->listTables();

        $data = [
    ["title" => "Ver gotas", "content" => "Q.50.00"],
    ["title" => "Silksong", "content" => "$7.00 o piratear"]
        ];

        return view('Articles/index', [
        "articles" => $data
        ]);
    }

}