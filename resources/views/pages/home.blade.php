@extends('layouts.app')
@section('title', 'Copperhall')
@section('meta_description', 'Content Agency is the operating desk Copperhall uses in Casablanca for local business work: customers, stock, money, and the people on the desk.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Local business</p>
<h1>Content Agency</h1>
<p>Content Agency is the operating desk Copperhall uses in Casablanca for local business work: customers, stock, money, and the people on the desk.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Copperhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Copperhall keeps</h2>
<p class="lede">These six books are the operating record for Content Agency. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Content Agency</h3><p>Job title, Booked for, Charge, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Content Agency</h3><p>Account, Contact, Handler, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperhall</h3><p>Reference, Chase on, Approved, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Skill, Overtime ok, Crew note, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Content Agency</h3><p>Tax number, Currency, Pack quantity, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperhall</h3><p>Location, Follow up, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Copperhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@content-agency.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@content-agency.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
