@extends('layouts.app')
@section('title', 'Amberline')
@section('meta_description', 'Amberline\'s Transport Budget is the transport record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Transport</p>
<h1>Transport Budget</h1>
<p>Amberline\'s Transport Budget is the transport record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Amberline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Amberline keeps</h2>
<p class="lede">These six books are the operating record for Transport Budget. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Transport Budget</h3><p>Budget name, Period, Actual, Trip cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Transport Budget</h3><p>Account, Contact, Credit ok, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Amberline</h3><p>Money record, Payer, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Role title, Shift, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Transport Budget</h3><p>Supplier, Item, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Amberline</h3><p>Entry, Happened, Owner, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Amberline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@transport-budget.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@transport-budget.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
