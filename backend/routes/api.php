<?php

use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

  Route::get("/produtos",[ProdutoController::class,"index"]);
  Route::post("/produtos",[ProdutoController::class,"store"]);
  Route::get("/produtos/{id}",[ProdutoController::class,"show"]);
  Route::patch("/produtos/{id}",[ProdutoController::class,"update"]);
  Route::delete("/produtos/{id}",[ProdutoController::class,"destroy"]);