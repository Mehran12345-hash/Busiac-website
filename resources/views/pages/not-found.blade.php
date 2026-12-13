@extends('layouts.app')
@section('content')
<section class="not-found"><div class="container"><span class="eyebrow"><span></span> ERROR 404</span><h1>That page seems<br><em>to have moved.</em></h1><p>The link may be outdated or the page may no longer be available.</p><a class="btn btn-primary" href="{{ route('home') }}">Back to home <i data-lucide="arrow-up-right"></i></a></div></section>
@endsection
