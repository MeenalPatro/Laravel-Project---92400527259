@extends('layouts.panel')
@section('title', 'Edit DNS record')
@section('crumb', 'Edit DNS record')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">ADMIN DNS EDIT</span>
        <h1>Edit {{ $record->type }} record</h1>
        <p>Update DNS settings for {{ $record->domain->domain_name }}{{ $record->domain->domain_extension }}.</p>
    </div>
</div>
<x-dns-record-form :action="route('admin.dns-records.update', $record)" method="PUT" :record="$record" :domains="$domains" :is-admin="true" :is-local-only="$isLocalOnly" submit-label="Save changes" />
@endsection
