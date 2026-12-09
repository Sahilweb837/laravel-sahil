@extends('layouts.app')

@section('title', 'Gallery | Netcoder Technology - Explore Our IT Training, workshops, activities Moments')
@section('meta_description', 'Explore the Netcoder Technology gallery to see highlights from our IT training programs, student projects, workshops, and events in Dharamshala. Discover the vibrant learning community we foster')
@section('canonical')
    <link rel="canonical" href="https://www.netcoder.in/gallery">
@endsection
@section('content')<!-- Website tracking -->
<script>
window.AisensyConfig = { baseUrl: 'https://backend.aisensy.com' };
!function(a,i,s,e){a.Aisensy=a.Aisensy||{q:[],init:function(){this.q.push(['init'].concat([].slice.call(arguments)))},track:function(){this.q.push(['track'].concat([].slice.call(arguments)))}};
var d=i.createElement(s);d.async=1;d.src=e;var f=i.getElementsByTagName(s)[0];f.parentNode.insertBefore(d,f);
}(window,document,'script','https://d1fviw7lxswn81.cloudfront.net/system/aisensy.min.js');
Aisensy.init('SIG-Pfve4Ixf2Z');
</script>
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
        <img src="{{ asset('images/netcoder classroom.jpg') }}" alt="Netcoder Classroom" loading="lazy" decoding="async">
    </div>
    <div>
        <img src="{{ asset('images/netcoder lab.jpg') }}" alt="Netcoder Lab" loading="lazy" decoding="async">
    </div>
    <div>
        <img src="{{ asset('images/Event-Netcoder.jpg') }}" alt="Netcoder Event" loading="lazy" decoding="async">
    </div>
    <div>
        <img src="{{ asset('images/Award- netcoder.jpg') }}" alt="Netcoder Award" loading="lazy" decoding="async">
    </div>
    <div>
        <img src="{{ asset('images/img-NT.jpg') }}" alt="Netcoder Training" loading="lazy" decoding="async">
    </div>
    <div>
        <img src="{{ asset('images/Int-Netcoder.jpg') }}" alt="Netcoder Internship Certificate" loading="lazy" decoding="async">
    </div>
    <div>
        <img src="{{ asset('images/Internship- Netcoder.png') }}" alt="Netcoder Internship" loading="lazy" decoding="async">
    </div>
    <div>
        <img src="{{ asset('images/Internship-Students.jpg') }}" alt="Netcoder Students" loading="lazy" decoding="async">
    </div>
    <div>
        <img src="{{ asset('images/Workshop-Netcoder.jpg') }}" alt="Netcoder Workshop" loading="lazy" decoding="async">
    </div>
    <div>
        <img src="{{ asset('images/06.jpg') }}" alt="Netcoder Activity" loading="lazy" decoding="async">
    </div>
</div>
@endsection
