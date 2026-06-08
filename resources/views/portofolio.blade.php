<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio</title>

    <style>
    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #87CEEB, #E0F7FF);
    min-height:100vh;
}

.container{
    width:90%;
    max-width:1200px;
    margin:auto;
    padding:30px 0;
}

/* HERO */
.hero{
    background:white;
    padding:40px;
    border-radius:15px;
    margin-bottom:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.hero-content{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:40px;
    flex-wrap:wrap;
}

.hero-text{
    text-align:center;
}

.hero-text h3{
    color:#00AEEF;
    font-size:22px;
    margin-bottom:10px;
    letter-spacing:2px;
}

.hero-text h1{
    color:#0077B6;
    font-size:50px;
    margin-bottom:10px;
}

.hero-text p{
    color:#555;
    font-size:18px;
}

.hero-image img{
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid #87CEEB;
    box-shadow:0 4px 10px rgba(0,0,0,.2);
}

/* CARD */
.card{
    background:white;
    padding:25px;
    margin-bottom:25px;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

h2{
    color:#0077B6;
    border-bottom:3px solid #87CEEB;
    padding-bottom:10px;
    margin-bottom:20px;
}

ul{
    padding-left:20px;
}

li{
    margin-bottom:8px;
}

.project{
    border-left:5px solid #00AEEF;
    padding-left:15px;
    margin-bottom:15px;
}

.project h3{
    color:#0077B6;
    margin-bottom:10px;
}

a{
    color:#00AEEF;
    text-decoration:none;
    font-weight:bold;
}

a:hover{
    text-decoration:underline;
}

.contact-item{
    margin-bottom:10px;
}

.logout-btn{
    background:#00AEEF;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

.logout-btn:hover{
    background:#0077B6;
}

.footer{
    text-align:center;
    color:#555;
    margin-top:20px;
}

/* DARK MODE */

.theme-btn{
    position:fixed;
    top:20px;
    left:20px;
    background:#0077B6;
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    z-index:9999;
}

.theme-btn:hover{
    background:#005f8c;
}

.dark{
    background:#0f172a;
}

.dark .hero,
.dark .card{
    background:#1e293b;
}

.dark h1,
.dark h2,
.dark h3{
    color:#38bdf8;
}

.dark p,
.dark li,
.dark strong{
    color:white;
}

.dark a{
    color:#38bdf8;
}

.dark .logout-btn{
    background:#2563eb;
}

.dark .logout-btn:hover{
    background:#1d4ed8;
}

</style>
</head>
<body>

<button id="themeBtn" class="theme-btn">
    🌙 Dark Mode
</button>

<div class="hero">
    <div class="hero-content">

        <div class="hero-text">
            <h3>HALO, NAMA SAYA</h3>
            <h1>DEZQIYA NUR ANNISA</h1>
            <p>Mahasiswa & Web Developer</p>
        </div>

        <div class="hero-image">
            <img src="{{ asset('images/dezqiya.jpg') }}" alt="Foto Profil">
        </div>

    </div>
</div>

<div class="card">
    <h2>Tentang Saya</h2>

    <p>
        {{ $user->profile->description }}
    </p>

    <p>
        <strong>Alamat:</strong>
        {{ $user->profile->address }}
    </p>
</div>


   <div class="card">
    <h2>Keahlian</h2>

    <ul>
        @forelse($user->skills as $skill)
            <li>
                <strong>{{ $skill->skill_name }}</strong>
                ({{ ucfirst($skill->proficiency_level) }})

                @if($skill->category)
                    - {{ $skill->category }}
                @endif
            </li>
        @empty
            <li>Belum ada data skill.</li>
        @endforelse
    </ul>
</div>

    <div class="card">
    <h2>Pengalaman</h2>

    @forelse($user->experiences as $experience)
        <div style="margin-bottom:20px;">
            <h3>{{ $experience->position_title }}</h3>

            <p>
                <strong>{{ $experience->organization_name }}</strong>
            </p>

            <p>
                {{ $experience->start_date }}
                -
                {{ $experience->is_current ? 'Sekarang' : $experience->end_date }}
            </p>

            @if($experience->description)
                <p>{{ $experience->description }}</p>
            @endif
        </div>
        <hr>
    @empty
        <p>Belum ada pengalaman.</p>
    @endforelse
</div>

    <div class="card">
    <h2>Project</h2>

    @forelse($user->projects as $project)
        <div class="project">

            <h3>{{ $project->project_title }}</h3>

            @if($project->project_type)
                <p>
                    <strong>Tipe:</strong>
                    {{ $project->project_type }}
                </p>
            @endif

            @if($project->role)
                <p>
                    <strong>Role:</strong>
                    {{ $project->role }}
                </p>
            @endif

            @if($project->client_name)
                <p>
                    <strong>Client:</strong>
                    {{ $project->client_name }}
                </p>
            @endif

            @if($project->description)
                <p>{{ $project->description }}</p>
            @endif

            @if($project->technologies)
                <p>
                    <strong>Teknologi:</strong>
                    {{ $project->technologies }}
                </p>
            @endif

            @if($project->project_url)
                <p>
                    <a href="{{ $project->project_url }}" target="_blank">
                        Demo Project
                    </a>
                </p>
            @endif

            @if($project->github_url)
                <p>
                    <a href="{{ $project->github_url }}" target="_blank">
                        Github Repository
                    </a>
                </p>
            @endif

        </div>

        <hr>

    @empty
        <p>Belum ada project.</p>
    @endforelse
</div>

    <div class="card">
    <h2>Kontak</h2>

    @forelse($user->contacts as $contact)
        @if($contact->is_public)
            <p>
                <strong>{{ ucfirst($contact->contact_type) }}</strong> :
                {{ $contact->contact_value }}
            </p>
        @endif
    @empty
        <p>Belum ada data kontak.</p>
    @endforelse
</div>

<div style="
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-bottom:20px;
">

    <a href="{{ route('dashboard') }}"
       style="
       background:#0077B6;
       color:white;
       padding:12px 20px;
       border-radius:8px;
       text-decoration:none;
       display:flex;
       align-items:center;">
       Dashboard
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">
            Logout
        </button>
    </form>

</div>

</div>

<script>

const btn = document.getElementById('themeBtn');

if(localStorage.getItem('theme') === 'dark'){
    document.body.classList.add('dark');
    btn.innerHTML = '☀️ Light Mode';
}

btn.addEventListener('click', () => {

    document.body.classList.toggle('dark');

    if(document.body.classList.contains('dark')){
        localStorage.setItem('theme','dark');
        btn.innerHTML = '☀️ Light Mode';
    }else{
        localStorage.setItem('theme','light');
        btn.innerHTML = '🌙 Dark Mode';
    }

});

</script>

</body>
</body>
</html>