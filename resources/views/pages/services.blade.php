@extends('layouts.app')
@section('title', 'Transport Budget')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Amberline\'s Transport Budget is the transport record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Transport Budget</h3><p>Budget name, Period, Actual, Trip cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Transport Budget</h3><p>Account, Contact, Credit ok, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Amberline</h3><p>Money record, Payer, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Role title, Shift, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Transport Budget</h3><p>Supplier, Item, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Amberline</h3><p>Entry, Happened, Owner, Minutes</p></div></a></div>
</div></section>
@endsection
