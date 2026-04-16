@extends('admin.layout')

@section('title', " | Dashboard")

@section('content')
<div class="container my-3 mx-2">
    @if (session()->get('status'))
    <div class="alert alert-info">
        {{ session()->get('status') }}
    </div>
    @endif
    Welcome {{ auth()->user()->name }}
</div>

@endsection