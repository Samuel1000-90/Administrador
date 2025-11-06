@extends('layouts.app')

@section('content')
<div class="container p-4">
    <h2 class="text-xl font-bold mb-4">Usuarios</h2>

    <form method="GET" class="mb-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por nombre o email" />
        <button>Buscar</button>
    </form>

    <table class="w-full table-auto">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Registrado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->created_at->format('Y-m-d') }}</td>
                <td><a href="{{ route('admin.users.show', $u) }}">Ver</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
