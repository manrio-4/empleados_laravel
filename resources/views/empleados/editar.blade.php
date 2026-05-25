<!DOCTYPE html>
<html>
<head><title>Editar Empleado</title></head>
<body>
    <h2>Editar Empleado</h2>
    <form action="{{ route('empleados.update', $empleado->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="{{ $empleado->nombre }}"><br>
        <label>Cargo:</label><br>
        <input type="text" name="cargo" value="{{ $empleado->cargo }}"><br>
        <label>Salario:</label><br>
        <input type="number" step="0.01" name="salario" value="{{ $empleado->salario }}"><br>
        <label>Fecha de contratación:</label><br>
        <input type="date" name="fecha_contratacion" value="{{ $empleado->fecha_contratacion }}"><br><br>
        <input type="submit" value="Actualizar">
    </form>
    <a href="{{ route('empleados.index') }}">Volver</a>
</body>
</html>