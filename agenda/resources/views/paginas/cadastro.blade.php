<x-layout titulo="cadastrar">
    <form action="/cadastrar/salvar" method="GET">
        @csrf <!-- Comandar a abertura e fechamento do servidor!-->
        <label >Data Compromisso</label>
        <input type="date" name="dataEvento"/><br><br>
    

        <label >Descrição:</label>
        <textArea type="text" name="descricaoTexto"></textArea>
        <br><br>

        <button type="submit">Salvar></button>
    </form>
    <a href="/"><button>Voltar</button></a>
</x-layout>