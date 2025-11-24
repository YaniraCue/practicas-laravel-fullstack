<?php

namespace App\Http\Controllers;

class HolaController {
   public function index() {
      return "Hola, mundo";
   }
   public function show($nombre) {
      return view('hola', ['nombre' => $nombre]);
   }
   
   public function articles(){
    // Datos de ejemplo (más adelante vendrán de la BD)
    $id = 1;
    $username = "Yanira";
    $articles = [
        "Cómo instalar Laravel paso a paso",
        "Introducción a Blade Templates",
        "Creando un CRUD con Eloquent"
    ];

    // Enviamos las variables a la vista
    return view('articles.page', compact('id', 'username', 'articles'));
   }
}
