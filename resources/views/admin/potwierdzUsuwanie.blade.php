@extends('admin.theme')
@section('tytul', 'Usuwanie materiału wideo')
@section('tresci')
@include('admin.partials.potwierdzUsuniecie', ['co' => 'ten materiał wideo'])
@endsection
