<h1>Kelola Project</h1>

<a href="{{ route('projects.create') }}">
    Tambah Project
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>Judul</th>
    <th>Tipe</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

@foreach($projects as $project)

<tr>

    <td>{{ $project->project_title }}</td>

    <td>{{ $project->project_type }}</td>

    <td>{{ $project->role }}</td>

    <td>

        <a href="{{ route('projects.edit',$project) }}">
            Edit
        </a>

        <form
            action="{{ route('projects.destroy',$project) }}"
            method="POST">

            @csrf
            @method('DELETE')

            <button type="submit">
                Hapus
            </button>

        </form>

    </td>

</tr>

@endforeach

</table>