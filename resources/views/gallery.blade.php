@extends('layouts.app')

@section('title', 'Gallery | Netcoder Technology - Explore Our IT Training, workshops, activities Moments')
@section('meta_description', 'Explore the Netcoder Technology gallery to see highlights from our IT training programs, student projects, workshops, and events in Dharamshala. Discover the vibrant learning community we foster')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/gallery/">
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
        <!--  -->
        <div class="page-title">
            <div>GALLERY</div>
            <p>HOME / <b>Gallery</b></p>
        </div>
    </section>
    <!--  -->
    <div class="container gallery-card">
        <div>
            <img src="{{ asset('images/netcoder classroom.jpg') }}" loading="lazy" decoding="async">
        </div>
        <div>
            <img src="{{ asset('images/netcoder lab.jpg') }}" loading="lazy" decoding="async">
        </div>
        <div>
            <img src="{{ asset('images/Event-Netcoder.jpg') }}" loading="lazy" decoding="async">
        </div>
        <div>
            <img src="{{ asset('images/Award- netcoder.jpg') }}" loading="lazy" decoding="async">
        </div>
        <div>
            <img src="{{ asset('images/img-NT.jpg') }}" loading="lazy" decoding="async">
        </div>
        <div>
            <img src="{{ asset('images/Int-Netcoder.jpg') }}" loading="lazy" decoding="async">
        </div>
        <div>
            <img src="{{ asset('images/Internship- Netcoder.png') }}" loading="lazy" decoding="async">
        </div>
        <div>
            <img src="{{ asset('images/Internship-Students.jpg') }}" loading="lazy" decoding="async">
        </div>
        <div>
            <img src="{{ asset('images/Workshop-Netcoder.jpg') }}" loading="lazy" decoding="async">
        </div>
        <div>
            <img src="{{ asset('images/06.jpg') }}" loading="lazy" decoding="async">
        </div>
    </div>

</body>

</html>
@endsection
