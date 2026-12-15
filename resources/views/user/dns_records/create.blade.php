@extends('layouts.panel')
@section('title', 'Add DNS record')
@section('crumb', 'Add DNS record')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">NEW DNS RECORD</span>
        <h1>Add DNS record <span class="heading-flower">✿</span></h1>
        <p>Choose one of your domains and enter its DNS record details.</p>
    </div>
</div>
<x-dns-record-form :action="route('user.dns-records.store')" :record="$record" :domains="$domains" :selected-domain-id="$selectedDomainId" :is-local-only="$isLocalOnly" submit-label="Save DNS record" />
@endsection
