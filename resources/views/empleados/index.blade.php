<!DOCTYPE html>
<html>
<head><title>Empleados</title></head>
<body>
    <h2>Lista de Empleados</h2>
    <a href="{{ route('empleados.create') }}">+ Nuevo Empleado</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Cargo</th>
            <th>Salario</th>
            <th>Fecha Contratación</th>
            <th>Acciones</th>
        </tr>
        @foreach($empleados as $e)
        <tr>
            <td>{{ $e->id }}</td>
            <td>{{ $e->nombre }}</td>
            <td>{{ $e->cargo }}</td>
            <td>{{ $e->salario }}</td>
            <td>{{ $e->fecha_contratacion }}</td>
            <td>
                <a href="{{ route('empleados.edit', $e->id) }}">Editar</a>
                <form action="{{ route('empleados.destroy', $e->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>