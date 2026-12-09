<x-layout titulo="consultar">
    <table>
        <thead>
            <tr>
                <th>Código </th>
                <th>Data   </th>
                <th>Descrição</th>
                <th>Editar   </th>
            </tr>
        </thead>
    
    <tBody>
        @foreach($ids as $id)
            <tr>
                <th>{{$id->id}}</th>
                <th>{{$id->dataEvento}}</th>
                <th>{{$id->descricao}}</th>
                <th>
                    <a href="#">
                    <i class="bi bi-pencil"></i>
                    </a>
                </th>

            </tr>


        @endforeach


    </tBody>

   
</table>
  <a href="/"><button>Voltar</button></a>
 
</x-layout>