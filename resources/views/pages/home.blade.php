@extends('layouts.app')
@section('title', 'Metroloft')
@section('meta_description', 'Metroloft\'s Equipment Maintenance Salon is the salon and wellness record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Salon and wellness</p>
<h1>Equipment Maintenance Salon</h1>
<p>Metroloft\'s Equipment Maintenance Salon is the salon and wellness record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Metroloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Metroloft keeps</h2>
<p class="lede">These six books are the operating record for Equipment Maintenance Salon. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Equipment Maintenance Salon</h3><p>Service, Stylist, Price, Retail product used</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Equipment Maintenance Salon</h3><p>Account, Contact, Opened, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Metroloft</h3><p>Payer, Net, Method, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Role title, Hired, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Equipment Maintenance Salon</h3><p>Item, Lead days, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Metroloft</h3><p>Witness, File reference, Next step, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Metroloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@equipment-maintenance-salon.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@equipment-maintenance-salon.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
