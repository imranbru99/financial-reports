@extends('layouts.app')

@section('title', 'Finreport')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Finreport</h1>
        <p>Finreport saves a named report, the period, and the one number the owner asked for.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Reports</a>
        </div>
        <ul><li><strong>Report</strong> — stored on each Financial Reports record.</li><li><strong>Period</strong> — stored on each Financial Reports record.</li><li><strong>Headline number</strong> — stored on each Financial Reports record.</li><li><strong>Note</strong> — stored on each Financial Reports record.</li></ul>
    </div>
</section>
@endsection
