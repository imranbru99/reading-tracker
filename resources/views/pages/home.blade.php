@extends('layouts.app')

@section('title', 'Pagecount')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Pagecount</h1>
        <p>Pagecount logs a book, the page you reached, and whether you finished.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Reading</a>
        </div>
        <ul><li><strong>Book</strong> — stored on each Reading Tracker record.</li><li><strong>Page</strong> — stored on each Reading Tracker record.</li><li><strong>Finished</strong> — stored on each Reading Tracker record.</li><li><strong>Note</strong> — stored on each Reading Tracker record.</li></ul>
    </div>
</section>
@endsection
