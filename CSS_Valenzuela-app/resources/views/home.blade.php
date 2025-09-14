@extends('layout')

@section('title', 'Home Page')

@section('content')
    <div class="position-fixed top-0 start-0 w-100 h-100 text-center text-white d-flex flex-column justify-content-center align-items-center"
         style="background: url('https://cspc.edu.ph/wp-content/uploads/2022/03/cspc-blue-2-scaled.jpg') no-repeat center center; background-size: cover;">

        <h1 class="display-4 fw-bold">Welcome to Camarines Sur Polytechnic Colleges</h1>
        <h2 class="display-4 fw-bold" style="color: #FFD700;">College of Computer Studies</h2>
        <p class="lead">Shaping for professional Information and Communications Technology</p>

        <div class="mt-4">
            <a href="about" class="btn btn-outline-light m-2">Go to About Page</a>
            <a href="contact" class="btn btn-outline-warning m-2">Go to Contact Page</a>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Bootstrap JS + Popper (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Home Page Loaded");
        });
    </script>
@endsection
