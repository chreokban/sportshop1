@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card border-0 shadow-lg"
                 style="border-radius:25px; overflow:hidden;">


                {{-- Header --}}
                <div class="bg-primary text-white text-center p-4">

                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=ffffff&color=0d6efd"
                         width="120"
                         height="120"
                         class="rounded-circle border border-4 border-white shadow">

                    <h3 class="mt-3 mb-1">
                        {{ Auth::user()->name }}
                    </h3>

                    <p class="mb-0 opacity-75">
                        {{ Auth::user()->email }}
                    </p>

                </div>



                {{-- Body --}}
                <div class="card-body p-4">


                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span class="text-muted">
                            <i class="bi bi-person me-2"></i>
                            Full Name
                        </span>

                        <strong>
                            {{ Auth::user()->name }}
                        </strong>

                    </div>



                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span class="text-muted">
                            <i class="bi bi-envelope me-2"></i>
                            Email
                        </span>

                        <strong>
                            {{ Auth::user()->email }}
                        </strong>

                    </div>



                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span class="text-muted">
                            <i class="bi bi-shield-check me-2"></i>
                            Role
                        </span>

                        @if(Auth::user()->role == 'admin')

                            <span class="badge bg-warning text-dark px-3 py-2">
                                Admin
                            </span>

                        @else

                            <span class="badge bg-success px-3 py-2">
                                User
                            </span>

                        @endif

                    </div>


                    <hr>


                    {{-- Edit Profile --}}
                    <a href="{{ url('/profile/edit') }}"
                       class="btn btn-primary w-100"
                       style="border-radius:30px;">

                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Profile

                    </a>


                    {{-- Back to Website --}}
                    <a href="{{ url('/') }}"
                       class="btn btn-outline-secondary w-100 mt-3"
                       style="border-radius:30px;">

                        <i class="bi bi-arrow-left me-2"></i>
                        Back to Website

                    </a>


                </div>

            </div>

        </div>

    </div>

</div>

@endsection