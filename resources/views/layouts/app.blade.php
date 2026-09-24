<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title.' - '.config('app.name', 'HRIS') : config('app.name', 'HRIS') }}</title>

        <link href="{{ asset('vendor/gentelella/css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('vendor/gentelella/css/font-awesome.min.css') }}" rel="stylesheet">
        <link href="{{ asset('vendor/gentelella/css/custom.min.css') }}" rel="stylesheet">

        @vite(['resources/js/app.js'])

        @stack('styles')
    </head>
    <body class="nav-md">
        <div class="container body">
            <div class="main_container">
                @include('layouts.navigation')

                <!-- page content -->
                <div class="right_col" role="main">
                    <div class="page-title">
                        <div class="title_left">
                            @isset($header)
                                {{ $header }}
                            @endisset
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
                <!-- /page content -->

                <!-- footer content -->
                <footer>
                    <div class="pull-right">
                        HRIS PT. Interskala Medika Indonesia
                    </div>
                    <div class="clearfix"></div>
                </footer>
                <!-- /footer content -->
            </div>
        </div>

        <script src="{{ asset('vendor/gentelella/js/jquery.min.js') }}"></script>
        <script src="{{ asset('vendor/gentelella/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('vendor/gentelella/js/custom.min.js') }}"></script>

        @stack('scripts')
    </body>
</html>