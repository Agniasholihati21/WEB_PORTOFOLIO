<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portofolio</title>
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: Arial; background:#f2f2f2; margin:0; }

        nav {
            display:flex;
            justify-content:space-between;
            background:#ddd;
            padding:10px 20px;
            position:sticky;
            top:0;
        }

        nav ul {
            display:flex;
            gap:15px;
            list-style:none;
        }

        nav ul li a {
            text-decoration:none;
            color:black;
        }

        .hero { background:#8fb3d9; text-align:center; padding:40px; }
        .section { padding:20px; }
        .blue { background:#8fb3d9; }

        .profile { display:flex; gap:20px; margin-bottom:20px; }
        .photo img { width:120px; height:120px; object-fit:cover; }

        .skills { display:flex; gap:20px; }
        .box { background:#1f5d7a; color:#fff; padding:10px; width:200px; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <h2>Portofolio</h2>
    <ul>
        <li><a href="#beranda">Beranda</a></li>
        <li><a href="#profile">Profile</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#experience">Experience</a></li>
        <li><a href="#project">Project</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>

<!-- HERO -->
<div class="hero" id="beranda">
    <h3>SELAMAT DATANG DI PORTOFOLIO SAYA</h3>
    @foreach($profiles as $profile)
    @endforeach
</div>

<!-- PROFILE -->
<div class="section" id="profile">
    <h3>Profile</h3>
    @foreach($profiles as $profile)
    <div class="profile">
        <div class="photo">
            <img src="{{ asset('storage/'.$profile->foto_profil) }}">
        </div>
        <div>
            <p><b>{{ $profile->username }}</b></p>
            <p>{{ $profile->visi_profesional }}</p>
            <p>{{ $profile->misi_profesional }}</p>
            <p>{{ $profile->location }}</p>
            <p>{{ $profile->date_of_birth }}</p>
        </div>
    </div>
    @endforeach
</div>

<!-- SKILLS -->
<div class="section blue" id="skills">
    <h3>Skills</h3>

    <div class="skills">

        <!-- BOX NAMA SKILL -->
        <div class="box">
            <p><b>Nama Skill:</b></p>
            <ul>
                @foreach($skills as $skill)
                    <li>{{ $skill->nama_skill }}</li>
                @endforeach
            </ul>
        </div>

        <!-- BOX KATEGORI -->
        <div class="box">
            <p><b>Kategori:</b></p>
            <ul>
                @foreach($skills->unique('kategori') as $skill)
                    <li>{{ $skill->kategori }}</li>
                @endforeach
            </ul>
        </div>

    </div>

    <!-- PROFICIENCY LEVEL -->
    <div style="margin-top:20px;">
        <p><b>Proficiency level:</b></p>

        @foreach($skills as $skill)

            @php
                $percent = match($skill->tingkat_kemampuan) {
                    'BEGINNER' => 25,
                    'INTERMEDIATE' => 50,
                    'ADVANCED' => 75,
                    'EXPERT' => 100,
                    default => 0
                };
            @endphp

            <div style="margin-bottom:10px;">
                <small>{{ $skill->nama_skill }}</small>

                <div style="background:#ddd; height:15px; border-radius:3px;">
                    <div style="
                        width: {{ $percent }}%;
                        background:#1f5d7a;
                        height:100%;
                        border-radius:3px;
                        color:white;
                        font-size:10px;
                        text-align:right;
                        padding-right:5px;
                    ">
                        {{ $percent }}%
                    </div>
                </div>
            </div>

        @endforeach
    </div>

</div>


<!-- EXPERIENCE -->
<div class="section" id="experience">
    <h3>Experience</h3>
    @foreach($experiences as $exp)
        <ul>
            <li><b>{{ $exp->nama_organisasi }}</b></li>
            <li>{{ $exp->posisi }}</li>
            <li>{{ $exp->tanggal_mulai }} - {{ $exp->tanggal_akhir }}</li>
            <li>{{ $exp->status }}</li>
            <li>{{ $exp->deskripsi }}</li>
        </ul>
    @endforeach
</div>

<!-- PROJECT -->
<div class="section blue" id="project">
    <h3>Project</h3>
    @foreach($projects as $project)
        <ul>
            <li><b>{{ $project->project_title }}</b></li>
            <li>{{ $project->project_type }}</li>
            <li>{{ $project->tanggal_mulai }} - {{ $project->tanggal_akhir }}</li>
            <li>{{ $project->deskripsi }}</li>
        </ul>
    @endforeach
</div>

<!-- CONTACT -->
<div class="section" id="contact">
    <h3>Contact</h3>
    @foreach($contacts as $contact)
        <p>{{ $contact->jenis_kontak }} : {{ $contact->kontak }}</p>
    @endforeach
</div>

</body>
</html>