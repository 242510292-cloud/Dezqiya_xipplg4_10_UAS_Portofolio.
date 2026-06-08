<h1>Tambah Project</h1>

<form action="{{ route('projects.store') }}" method="POST">

@csrf

<input type="text" name="project_title" placeholder="Judul Project">

<br><br>

<input type="text" name="project_type" placeholder="Tipe Project">

<br><br>

<input type="text" name="client_name" placeholder="Client">

<br><br>

<input type="text" name="role" placeholder="Role">

<br><br>

<textarea name="description"
placeholder="Deskripsi"></textarea>

<br><br>

<input type="text"
name="technologies"
placeholder="Laravel, MySQL, Bootstrap">

<br><br>

<input type="url"
name="project_url"
placeholder="Demo URL">

<br><br>

<input type="url"
name="github_url"
placeholder="Github URL">

<br><br>

<button type="submit">
    Simpan
</button>

</form>