@php
    $siteSetting = \App\Models\SiteSetting::first();
@endphp
<meta charset="utf-8">
<title>{{ !empty($siteSetting) ? $siteSetting->site_name : 'Admin Panel' }} {{ (!empty($siteSetting) && !empty($siteSetting->tagline)) ? ' | '.$siteSetting->tagline : '' }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
@if(!empty($siteSetting) && !empty($siteSetting->favicon))
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $siteSetting->favicon) }}">
@else
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
@endif
<meta name="description" content="{{ !empty($siteSetting) ? $siteSetting->meta_description : '' }}">
<meta name="keywords" content="{{ !empty($siteSetting) ? $siteSetting->meta_keywords : '' }}">
<link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet">




