@extends('layout.admin-layout')

@section('content')
    {{-- Jumbotron...! --}}
    <div class="card border-0 shadow-sm rounded">
        <div class="card-header">
            

            <div class="card-body" style="background-color: hsl(264, 30%, 50%);">
                <div class="row">
                    <div class="container mt-5">
                        <div class="row">
                            <div class="col">
                                <div class="p-4 shadow-4 rounded-4" style="background-color: hsl(0, 0%, 80%);">
                                    <div class="d-flex justify-content-center align-items-center flex-column">
                                        <div class="mb-4">@auth



                                            @endauth
                                        </div>
                                        <h2>Hello Admin!</h2>

                                        <p>This is a simple hero unit, a simple jumbotron-style component for calling extra
                                            attentionmto featured content or information.
                                        </p>

                                        <hr class="my-4">

                                        <p>It uses ultility classes for typography and spacing to space content out whitin
                                            the
                                            Larger container.

                                        </p>

                                    
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
@endsection
