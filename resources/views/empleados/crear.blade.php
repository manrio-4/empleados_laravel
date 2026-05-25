<!DOCTYPE html>
<html>
<head><title>Nuevo Empleado</title></head>
<body>
    <h2>Nuevo Empleado</h2>
    <form action="{{ route('empleados.store') }}" method="POST">
        @csrf
        <label>Nombre:</label><br>
        <input type="text" name="nombre"><br>
        <label>Cargo:</label><br>
        <input type="text" name="cargo"><br>
        <label>Salario:</label><br>
        <input type="number" step="0.01" name="salario"><br>
        <label>Fecha de contratación:</label><br>
        <input type="date" name="fecha_contratacion"><br><br>
        <input type="submit" value="Guardar">
    </form>
    <a href="{{ route('empleados.index') }}">Volver</a>
</body>
</html>