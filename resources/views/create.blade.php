<form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <label for="title">Título:</label>
    <input type="text" name="title" id="title">

    <label for="content">Contenido:</label>
    <textarea name="content" id="content"></textarea>

    <label for="attachments">Subir archivos (Máx 5):</label>
    <input type="file" name="attachments[]" id="attachments" multiple>
    
    @error('attachments')
        <span style="color: red;">{{ $message }}</span>
    @enderror

    <button type="submit">Guardar Post</button>
</form>