<form action="{{ route('backup.restore') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Selecciona archivo SQL:</label>
    <input type="file" name="sql_file" required>
    <button type="submit">Restaurar</button>
</form>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif
