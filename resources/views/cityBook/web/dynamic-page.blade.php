@extends('layouts.cityBook')

@section('data-header')

@endsection

@section('data-modal')

@endsection

@section('additional-styles')

    {{-- RECURSOS BASE --}}

    <link
        href="{{ URL::asset($resourcePathServer.'libs/toast/jquery.toast.min.css') }}"
        rel="stylesheet"
        type="text/css"
    >

    {{-- RECURSOS CSS DINÁMICOS --}}

    @foreach($dynamicPage['resources']['css'] ?? [] as $resource)

        @if($resource['enabled'] ?? true)

            @switch($resource['type'])

                @case('URL')

                    <link
                        href="{{ $resource['source'] }}"
                        rel="stylesheet"
                        type="text/css"
                    >

                    @break

                @case('FILE')

                    <link
                        href="{{ URL::asset($resource['source']) }}"
                        rel="stylesheet"
                        type="text/css"
                    >

                    @break

                @case('INLINE')

                    <style>
                        {!! $resource['content'] ?? '' !!}
                    </style>

                    @break

            @endswitch

        @endif

    @endforeach

@endsection


@section('additional-scripts')

    {{-- RECURSOS JAVASCRIPT DINÁMICOS --}}

    @foreach($dynamicPage['resources']['js'] ?? [] as $resource)

        @if($resource['enabled'] ?? true)

            @switch($resource['type'])

                @case('URL')

                    <script src="{{ $resource['source'] }}"></script>

                    @break

                @case('FILE')

                    <script src="{{ URL::asset($resource['source']) }}"></script>

                    @break

                @case('INLINE')

                    <script>
                        {!! $resource['content'] ?? '' !!}
                    </script>

                    @break

            @endswitch

        @endif

    @endforeach

@endsection


@section('content')

    {!! $dynamicPage['html_content'] ?? '' !!}

@endsection


@section('aside-manager')

@endsection
