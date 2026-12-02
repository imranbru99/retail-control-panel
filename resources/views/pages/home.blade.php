@extends('layouts.app')
@section('title', 'Driftworks')
@section('meta_description', 'Driftworks in Addis Ababa: For retail in Addis Ababa, Driftworks uses Retail Control Panel instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Retail</p>
<h1>Retail Control Panel</h1>
<p>Driftworks in Addis Ababa: For retail in Addis Ababa, Driftworks uses Retail Control Panel instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Driftworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Driftworks keeps</h2>
<p class="lede">These six books are the operating record for Retail Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Control Panel</h3><p>Counter, SKU, Aisle, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Control Panel</h3><p>Shopper, Loyalty code, Visits, Opted in</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Driftworks</h3><p>Money record, Issued, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Person, Hourly rate, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Control Panel</h3><p>Supplier, Pack quantity, Last cost, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Driftworks</h3><p>Entry, Owner, Follow up, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Driftworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
