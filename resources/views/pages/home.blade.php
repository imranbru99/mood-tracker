@extends('layouts.app')

@section('title', 'Moodmark')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Moodmark</h1>
        <p>Moodmark saves a mood word, a score, the hour, and what was going on.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Mood</a>
        </div>
        <ul><li><strong>Mood</strong> — stored on each Mood Tracker record.</li><li><strong>Score</strong> — stored on each Mood Tracker record.</li><li><strong>Hour</strong> — stored on each Mood Tracker record.</li><li><strong>What was going on</strong> — stored on each Mood Tracker record.</li></ul>
    </div>
</section>
@endsection
