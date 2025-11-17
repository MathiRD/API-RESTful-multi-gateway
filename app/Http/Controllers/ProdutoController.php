<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalvarProdutoRequest;
use App\Models\Produto;
use Illuminate\Http\JsonResponse;

class ProdutoController extends Controller
{
    public function index(): JsonResponse
    {
        $produtos = Produto::paginate();

        return response()->json($produtos);
    }

    public function store(SalvarProdutoRequest $request): JsonResponse
    {
        $produto = Produto::create($request->validated());

        return response()->json($produto, 201);
    }

    public function show(Produto $produto): JsonResponse
    {
        return response()->json($produto);
    }

    public function update(SalvarProdutoRequest $request, Produto $produto): JsonResponse
    {
        $produto->update($request->validated());

        return response()->json($produto);
    }

    public function destroy(Produto $produto): JsonResponse
    {
        $produto->delete();

        return response()->json([], 204);
    }
}