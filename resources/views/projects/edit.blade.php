<h1>Edit Project</h1>

<form
action="{{ route('projects.update',$project) }}"
method="POST">

@csrf
@method('PUT')

<input
type="text"
name="project_title"
value="{{ $project->project_title }}">

<br><br>

<input
type="text"
name="project_type"
value="{{ $project->project_type }}">

<br><br>

<input
type="text"
name="client_name"
value="{{ $project->client_name }}">

<br><br>

<input
type="text"
name="role"
value="{{ $project->role }}">

<br><br>

<textarea name="description">{{ $project->description }}</textarea>

<br><br>

<button type="submit">
    Update
</button>

</form>