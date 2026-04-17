<h1>Halo, saya {{ $profile->name }}</h1>
<p>{{ $profile->about_me }}</p>
<h3>Hobi Saya:</h3>
<p>{{ $profile->hobbies }}</p>

<h2>Riwayat Pendidikan</h2>
<ul>
    @foreach($educations as $edu)
        <li>{{ $edu->institution_name }} ({{ $edu->start_year }} - {{ $edu->end_year ?? 'Sekarang' }})</li>
    @endforeach
</ul>

<h2>Portofolio Proyek</h2>
<div class="grid">
    @foreach($projects as $project)
        <div class="card">
            <h3>{{ $project->title }}</h3>
            <p>{{ $project->description }}</p>
        </div>
    @endforeach
</div>