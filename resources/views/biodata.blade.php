<!-- resources/views/biodata.blade.php -->
@extends('layouts.app')

@section('title', 'Portfolio - Dhito Afrian')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('main-content')
    <div class="main-content">
        @include('partials.tabs')

        @include('partials.tab-biodata')
        @include('partials.tab-hobi')
        @include('partials.tab-skills')
        @include('partials.tab-portofolio')
        @include('partials.tab-posts') 
        @include('partials.modal')
    </div>
@endsection
