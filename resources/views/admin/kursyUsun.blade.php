@extends('admin.theme')
@section('tytul', 'Usuwanie testu')
@section('tresci')
@include('admin.partials.potwierdzUsuniecie', ['co' => 'ten test', 'skutek' => 'Test zniknie ze strony. Tej operacji nie da się cofnąć.', 'powrot' => '/admin/kursy'])
@endsection
