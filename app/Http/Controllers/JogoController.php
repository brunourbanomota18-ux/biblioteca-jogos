<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jogo;

class JogoController extends Controller
{
    public function index(Request $request)
    {
        // Inicia a consulta ao banco
        $query = Jogo::query();

        // 1. Lógica da BUSCA
        if ($request->has('busca')) {
            $query->where('titulo', 'like', '%' . $request->busca . '%');
        }

        // 2. Lógica da ORDENAÇÃO (Aqui estava faltando!)
        if ($request->ordem == 'alfabetica') {
            $query->orderBy('titulo', 'asc'); // A-Z
        } 
        elseif ($request->ordem == 'nota_menor') {
            $query->orderBy('nota', 'asc'); // 0 -> 10
        }
        elseif ($request->ordem == 'recentes') {
            $query->orderBy('created_at', 'desc'); // Mais novos primeiro
        }
        elseif ($request->ordem == 'antigos') {
            $query->orderBy('created_at', 'asc'); // Mais velhos primeiro
        }
        elseif ($request->ordem == 'nota_maior') {
            $query->orderBy('nota', 'desc'); // 10 -> 0
        }
        else {
            // Padrão (se não escolher nada): Maior Nota primeiro
            $query->orderBy('nota', 'desc'); 
        }

        // Pega os resultados finais
        $jogos = $query->get();
        
        // Manda para a tela
        return view('jogos.index', ['jogos' => $jogos]);
    }

    public function create()
    {
        return view('jogos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->all();

        if ($request->hasFile('capa')) {
            $caminhoImagem = $request->file('capa')->store('capas', 'public');
            $dados['capa'] = $caminhoImagem;
        }

        Jogo::create($dados);
        return redirect()->route('jogos.index');
    }

    public function edit($id)
    {
        $jogo = Jogo::findOrFail($id);
        return view('jogos.edit', ['jogo' => $jogo]);
    }

    public function update(Request $request, $id)
    {
        $jogo = Jogo::findOrFail($id);
        $dados = $request->all();

        if ($request->hasFile('capa')) {
            $caminhoImagem = $request->file('capa')->store('capas', 'public');
            $dados['capa'] = $caminhoImagem;
        }

        $jogo->update($dados);
        return redirect()->route('jogos.index');
    }

    public function destroy($id)
    {
        Jogo::findOrFail($id)->delete();
        return redirect()->route('jogos.index');
    }
}