@extends('layouts.app')
@section('title', 'Primegate')
@section('meta_description', 'Professional Analytics is the operating desk Primegate uses in Rome for professional services work: customers, stock, money, and the people on the office.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Rome · Professional services</p>
<h1>Professional Analytics</h1>
<p>Professional Analytics is the operating desk Primegate uses in Rome for professional services work: customers, stock, money, and the people on the office.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Primegate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Primegate keeps</h2>
<p class="lede">These six books are the operating record for Professional Analytics. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Analytics</h3><p>Matter, Client, Window start, Balance</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Analytics</h3><p>Account, Contact, Reference, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primegate</h3><p>Money record, Tax, Reference, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Rome</h3><p>Person, Hours this week, Skill, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Analytics</h3><p>Supplier, Minimum order, Contract until, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primegate</h3><p>Owner, Closed, Witness, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Primegate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-analytics.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-analytics.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
