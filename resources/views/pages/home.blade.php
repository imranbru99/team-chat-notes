@extends('layouts.app')

@section('title', 'Chatnote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Chatnote</h1>
        <p>Chatnote saves a decision that happened in chat so it does not vanish.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Chat notes</a>
        </div>
        <ul><li><strong>Channel</strong> — stored on each Team Chat Notes record.</li><li><strong>Decision</strong> — stored on each Team Chat Notes record.</li><li><strong>Date</strong> — stored on each Team Chat Notes record.</li><li><strong>Who keeps it</strong> — stored on each Team Chat Notes record.</li></ul>
    </div>
</section>
@endsection
