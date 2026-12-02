@extends('layouts.app')
@section('title', 'Willowlane')
@section('meta_description', 'Wholesale to Retail is the operating desk Willowlane uses in Karachi for retail work: customers, stock, money, and the people on the shop.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Retail</p>
<h1>Wholesale to Retail</h1>
<p>Wholesale to Retail is the operating desk Willowlane uses in Karachi for retail work: customers, stock, money, and the people on the shop.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Willowlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Willowlane keeps</h2>
<p class="lede">These six books are the operating record for Wholesale to Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale to Retail</h3><p>Counter, SKU, Aisle, Taxable</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale to Retail</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowlane</h3><p>Money record, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Shift, Hourly rate, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale to Retail</h3><p>Supplier, Supplier SKU, Last cost, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowlane</h3><p>Entry, Time, Follow up, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Willowlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-to-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-to-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
