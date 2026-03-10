<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Debt Note') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite('resources/js/app.js')
        @endif
    </head>
    <body>
        <div class="container">
            <div class="row justify-content-center mt-5">
                <div class="display-3 fw-bold text-center">Debt Note</div>
            </div>

            <div class="row justify-content-center mt-5">
                <a class="btn btn-primary" href="{{ route('create') }}">Create Debt Log</a>
            </div>
            <div class="row justify-content-center mt-5">
            @foreach ($debts as $debt)
                <div class="card mt-3">
                    <div class="card-body">
                        <p class="display-6 fw-bold">{{$debt->name}}</p>
                        <p class="display-7 fw-bold"> Ammont: {{$debt->amount}}</p>
                        @if($debt->status == 'paid')
                            <div class="badge bg-success fw-bold">{{$debt->status}}</div>
                        @else
                            <div class="badge bg-warning fw-bold">{{$debt->status}}</div>
                        @endif
                        <div class="mt-3 flex d-flex card-text justify-content-around gap-3">
                            <a class="btn btn-warning w-100" href="{{ route('edit',$debt->id) }}">Edit</a>
                            <form class="w-100" action="{{ route('delete',$debt->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
            </div>
        </div>
    </body>
</html>
