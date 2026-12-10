<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\registrarAtividadeModel;//conectar a control e model

class registrarAtividadeControler extends Controller
{
    public function index(){
        return view('paginas.index');
    }

    public function telaCadastro(){
        return view('paginas.cadastro');
    }

    //criando o cadastrar/inserir na agenda
    public function cadastrar(Request $request){
        $data  =$request->input('dataEvento');
        $descricao = $request->input('descricaoTexto');
        //inserir no banco
        $model = new registrarAtividadeModel();//chamar a classe
        $model->dataEvento = $data;
        $model->descricao = $descricao;
        //Executar
        $model->save();
        return redirect('/cadastrar');
    }//fim do cadastrar

    public function consultar(){
        $ids = registrarAtividadeModel::all();
        return view('paginas.consultar', compact('ids'));
    }//fim do consultar

    public function editar($id){
        $dado = registrarAtividadeModel::findOrFail($id);
        return view('paginas.editar',compact('dado'));
    }//fim do editar

     public function atualizar(Request $request, $id){
        registrarAtividadeModel::where('id',$id)->update($request->all());
        return redirect('/consultar');
    }//fim do atualizar
    
    public function excluir(Request $request, $id){
        registrarAtividadeModel::where('id', $id)->delete($request->all());
        return redirect('/consultar');
    }//fim do excluir


}//fim da classe
