@extends('layouts.app')

@section('title', 'Mis chats')

@section('content')
    <div id="chat-app"
         data-list-url="{{ route('chats.list') }}"
         data-initial-id="{{ $initialId }}"></div>
@endsection

@push('scripts')
    @vite('resources/js/app.js')
@endpush