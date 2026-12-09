@extends('layouts.app')

@section('title', 'Gallery | Netcoder Technology - Explore Our IT Training, workshops, activities Moments')
@section('meta_description', 'Explore the Netcoder Technology gallery to see highlights from our IT training programs, student projects, workshops, and events in Dharamshala. Discover the vibrant learning community we foster')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/gallery">
@endsection
@section('content')
<section class="page-hero">
    <ul class="circles">
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
    </ul>
    <div class="page-title">
        <div>GALLERY</div>
        <p>HOME / <b>Gallery</b></p>
    </div>
</section>

<div class="container gallery-card">
    <div>
        <img height="3072" width="4096" src="{{ asset('images/netcoder classroom.webp') }}" alt="Netcoder Classroom" loading="lazy" decoding="async">
    </div>
    <div>
        <img height="3072" width="4096" src="{{ asset('images/netcoder lab.webp') }}" alt="Netcoder Lab" loading="lazy" decoding="async">
    </div>
    <div>
        <img height="791" width="1200" src="{{ asset('images/Event-Netcoder.webp') }}" alt="Netcoder Event" loading="lazy" decoding="async">
    </div>
    <div>
        <img height="2187" width="2852" src="{{ asset('images/Award- netcoder.webp') }}" alt="Netcoder Award" loading="lazy" decoding="async">
    </div>
    <div>
        <img height="2734" width="3493" src="{{ asset('images/img-NT.webp') }}" alt="Netcoder Training" loading="lazy" decoding="async">
    </div>
    <div>
        <img height="2747" width="3383" src="{{ asset('images/Int-Netcoder.webp') }}" alt="Netcoder Internship Certificate" loading="lazy" decoding="async">
    </div>
    <div>
        <img height="748" width="1000" src="{{ asset('images/Internship- Netcoder.webp') }}" alt="Netcoder Internship" loading="lazy" decoding="async">
    </div>
    <div>
        <img height="2826" width="3890" src="{{ asset('images/Internship-Students.webp') }}" alt="Netcoder Students" loading="lazy" decoding="async">
    </div>
    <div>
        <img height="1701" width="1907" src="{{ asset('images/Workshop-Netcoder.webp') }}" alt="Netcoder Workshop" loading="lazy" decoding="async">
    </div>
    <div>
        <img height="1106" width="1284" src="{{ asset('images/06.webp') }}" alt="Netcoder Activity" loading="lazy" decoding="async">
    </div>
</div>
@endsection
