@extends('layouts.app')
@section('title', 'Velvetbarn')
@section('meta_description', 'Garage Integration at Velvetbarn is how a Cairo garage opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Cairo · Automotive</p>
<h1>Garage Integration</h1>
<p>Garage Integration at Velvetbarn is how a Cairo garage opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvetbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvetbarn keeps</h2>
<p class="lede">These six books are the operating record for Garage Integration. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Garage Integration</h3><p>Job card, Plate, Due, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Garage Integration</h3><p>Account, Contact, Due, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvetbarn</h3><p>Reference, Money note, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Cairo</h3><p>Emergency contact, Shift, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Garage Integration</h3><p>Supplier SKU, Pack quantity, Contract until, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvetbarn</h3><p>Location, Follow up, Cost impact, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvetbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@garage-integration.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@garage-integration.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
