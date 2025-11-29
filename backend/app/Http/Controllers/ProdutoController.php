<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Models\Produto;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    
    public function index()
    {
        $produtos = Produto::all();
        return ApiResponse::success("Lista Produtos", $produtos);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            "descricao" => "required|string|max:150",
            "valor"     => "required|numeric"
        ]);

        if($validator->fails()){
            return ApiResponse::error("Erro de validação", $validator->errors(), 422);
        }

        $produto = Produto::create($validator->validated());

        return ApiResponse::success("Produto cadastrado com sucesso!", $produto, 201);        
    }

    public function show(string $id)
    {

        // 1. Usar findOrFail() (automático do Laravel)
        // Recebe um 404 padrão → funciona perfeitamente. mas no não posso usar if(!$produto)
        // 2. Usar find() com sua ApiResponse (personalizado)
        // Recebe seu próprio JSON → mais bonito e padronizado.

        $produto = Produto::find($id);

        if(!$produto){
            return ApiResponse::error("Produto não encontrado!", null, 404);
        }

        return ApiResponse::success("Produto", $produto);
    }

    public function update(Request $request, string $id)
    {
        $produto = Produto::find($id);
        if(!$produto){
            return ApiResponse::error("Produto não encontrado!", null, 404);
        }

        $validator = Validator::make($request->all(),[
            "descricao" => "sometimes|string|max:150",
            "valor"     => "sometimes|numeric"    
        ]);

        if($validator->fails()){
            return ApiResponse::error("Erro de validação", $validator->errors(), 422);    
        }

        $produto->update($validator->validated());

        return ApiResponse::success("Produto atualizado com sucesso!", $produto);
    }

    public function destroy(string $id)
    {
       $produto = Produto::find($id);
       if(!$produto){
            return ApiResponse::error("Produto não encontrado!", null, 404);
       }

       $produto->delete();

       return ApiResponse::success("Produto deletado com sucesso!", null);
    }
}
