@extends('layouts.app')
@section('title', 'Orchardpoint')
@section('meta_description', 'Open Orchardpoint when the desk in Stockholm needs Business Integration handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Stockholm · Local business</p>
<h1>Business Integration</h1>
<p>Open Orchardpoint when the desk in Stockholm needs Business Integration handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Orchardpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Orchardpoint keeps</h2>
<p class="lede">These six books are the operating record for Business Integration. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Integration</h3><p>Job title, Booked for, Due, Finished</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Integration</h3><p>Account, Phone, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardpoint</h3><p>Money record, Payer, Issued, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Stockholm</h3><p>Person, Role title, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Integration</h3><p>Supplier, Item, Pack quantity, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardpoint</h3><p>Entry, Happened, Location, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Orchardpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-integration.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-integration.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
