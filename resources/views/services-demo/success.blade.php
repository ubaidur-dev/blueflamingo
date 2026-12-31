
@extends('front.include.app')

@section('content')
    <x-services::success services-url="{{ route('services-demo.index') }}" />
@endsection
