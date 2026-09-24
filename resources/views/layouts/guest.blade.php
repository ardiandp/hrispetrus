<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'HRIS') }} - {{ __('Login') }}</title>

        <link rel="stylesheet" href="{{ asset('vendor/gentelella/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('vendor/gentelella/css/font-awesome.min.css') }}">
        <link rel="stylesheet" href="{{ asset('vendor/gentelella/css/custom.min.css') }}">
    </head>
    <body class="login">
        <div>
            <a class="hiddenanchor" id="signup"></a>
            <a class="hiddenanchor" id="signin"></a>

            <div class="login_wrapper">
                <div class="animate form login_form">
                    <section class="login_content">
                        <h1><i class="fa fa-paw"></i> {{ config('app.name', 'HRIS') }}</h1>

                        {{ $slot }}

                        <div class="separator">
                            <div class="clearfix"></div>
                            <br />
                            <div>
                                <p>© {{ date('Y') }} PT. Interskala Medika Indonesia. {{ __('All Rights Reserved.') }}</p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </body>
</html>