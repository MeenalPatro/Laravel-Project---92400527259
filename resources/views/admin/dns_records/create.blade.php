@extends('layouts.panel')
@section('title', 'Add DNS record')
@section('crumb', 'Add DNS record')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">ADMIN DNS ENTRY</span>
        <h1>Add DNS record <span class="heading-flower">✿</span></h1>
        <p>Select any registered domain and configure a new DNS record.</p>
    </div>
</div>
<x-dns-record-form :action="route('admin.dns-records.store')" :record="$record" :domains="$domains" :selected-domain-id="$selectedDomainId" :is-admin="true" :is-local-only="$isLocalOnly" submit-label="Save DNS record" />
@endsection
