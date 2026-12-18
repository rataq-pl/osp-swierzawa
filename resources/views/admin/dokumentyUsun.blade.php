@extends('admin.theme')
@section('tytul', 'Usuwanie dokumentów')
@section('tresci')
@include('admin.partials.potwierdzUsuniecie', ['co' => 'ten zestaw dokumentów', 'skutek' => 'Pliki przestaną być dostępne na stronie. Tej operacji nie da się cofnąć.', 'powrot' => '/admin/dokumenty'])
@endsection
