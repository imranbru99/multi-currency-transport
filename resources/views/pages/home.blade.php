@extends('layouts.app')
@section('title', 'Sableline')
@section('meta_description', 'Sableline\'s Multi Currency Transport is the transport record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Osaka · Transport</p>
<h1>Multi Currency Transport</h1>
<p>Sableline\'s Multi Currency Transport is the transport record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Sableline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Sableline keeps</h2>
<p class="lede">These six books are the operating record for Multi Currency Transport. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Currency Transport</h3><p>Unit, Plate, Delivered, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Currency Transport</h3><p>Account, Contact, Credit ok, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sableline</h3><p>Money record, Payer, Net, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Osaka</h3><p>Person, Role title, Hired, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Currency Transport</h3><p>Supplier, Item, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sableline</h3><p>Entry, Time, Owner, Location</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Sableline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-currency-transport.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-currency-transport.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
