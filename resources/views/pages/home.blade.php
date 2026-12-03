@extends('layouts.app')
@section('title', 'Lanterntable')
@section('meta_description', 'Istanbul is where Lanterntable put Audit Log Property. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Real estate</p>
<h1>Audit Log Property</h1>
<p>Istanbul is where Lanterntable put Audit Log Property. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lanterntable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lanterntable keeps</h2>
<p class="lede">These six books are the operating record for Audit Log Property. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Audit Log Property</h3><p>Property code, Address, Available, Keys ready</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Audit Log Property</h3><p>Account, Contact, Customer since, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lanterntable</h3><p>Currency, Late fee, Tax, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Station, Review, Emergency contact, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Audit Log Property</h3><p>Supplier contact, Contract until, Supply note, Tax number</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lanterntable</h3><p>Entry, Happened, Time, Location</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lanterntable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@audit-log-property.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@audit-log-property.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
