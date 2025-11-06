@extends('layouts.app')

@section('content')
<div class="container p-4">
    <h2 class="text-xl font-bold mb-4">Reportes</h2>

    <form method="GET" class="mb-3 flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar título o descripción" />
        <select name="type">
            <option value="">Todos los tipos</option>
            <option value="incidente" {{ request('type')=='incidente' ? 'selected' : '' }}>Incidente</option>
            <option value="error" {{ request('type')=='error' ? 'selected' : '' }}>Error</option>
            <option value="denuncia" {{ request('type')=='denuncia' ? 'selected' : '' }}>Denuncia</option>
            <option value="solicitud" {{ request('type')=='solicitud' ? 'selected' : '' }}>Solicitud</option>
        </select>
        <button>Filtrar</button>
    </form>

    <div class="space-y-3">
        @foreach($reports as $r)
            <div class="p-3 border rounded">
                <div class="flex justify-between">
                    <div>
                        <strong>{{ $r->title }}</strong> <small>({{ $r->type }})</small>
                        <div class="text-sm text-gray-600">Por: {{ $r->user->name }} — {{ $r->created_at->diffForHumans() }}</div>
                    </div>
                    <div><a href="{{ route('admin.reports.show', $r) }}">Ver</a></div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $reports->links() }}
    </div>
</div>
@endsection
