@extends('admin.theme')
@section('tytul', 'Usuwanie pytania')
@section('tresci')
@include('admin.partials.potwierdzUsuniecie', ['co' => 'to pytanie'])
@endsection
