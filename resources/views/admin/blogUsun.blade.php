@extends('admin.theme')
@section('tytul', 'Usuwanie wpisu')
@section('tresci')
@include('admin.partials.potwierdzUsuniecie', ['co' => 'ten wpis', 'skutek' => 'Wpis zniknie ze strony razem z treścią. Tej operacji nie da się cofnąć.', 'powrot' => '/admin/blog'])
@endsection
