@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Lista de Categorias</h2>
        <a class="btn btn-success" href="{{ route('categorias.create') }}">Nova Categoria</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Criado em</th>
                <th width="200px">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categorias as $categoria)
            <tr>
                <td>{{ $categoria->id }}</td>
                <td>{{ $categoria->nome }}</td>
                <td>{{ $categoria->descricao }}</td>
                
                <td>
                    {{ $categoria->created_at ? \Carbon\Carbon::parse($categoria->created_at)->timezone('America/Sao_Paulo')->format('d/m/Y H:i') : 'Sem data' }}
                </td>

                <td>
                    <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST">
                        <a class="btn btn-primary btn-sm" href="{{ route('categorias.edit', $categoria->id) }}">Editar</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection