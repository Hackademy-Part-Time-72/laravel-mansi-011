<x-app>
    <div class="container mt-5">
        <div class="p-5 mb-4 bg-body-tertiary rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">Benvenuto</h1>
                <p class="col-md-8 fs-4">In questa sezione potrai vedere i task rimanenti</p>
                <a href="{{ route('todo.create') }}" class="btn btn-primary btn-lg">Aggiungi
                    Nuovo</a>
            </div>
        </div>

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endsession
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Titolo</th>
                    <th scope="col">Descrizione</th>
                    <th scope="col">Completato</th>
                    <th scope="col">Azione</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($todos as $todo)
                    <tr>
                        <th scope="row">{{ $todo->id }}</th>
                        <td>{{ $todo->title }}</td>
                        <td>{{ $todo->description }}</td>
                        <td>{{ $todo->is_complete ? 'Fatto' : 'Da fare' }} </td>
                        <td class="d-flex">
                            <a href="{{ route('todo.edit', ['todo' => $todo]) }}" class="btn btn-warning">Modifica</a>
                            <form action="{{ route('todo.destroy', ['todo' => $todo]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Elimina</button>
                            </form>
                        </td>
                    </tr>
                @endforeach


            </tbody>
        </table>
    </div>
</x-app>
