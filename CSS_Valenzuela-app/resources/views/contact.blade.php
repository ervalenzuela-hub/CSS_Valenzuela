@extends('layout')

@section('title', 'Contact Page')

@section('content')
<div class="container-fluid py-4" style="min-height:100vh; position: relative;">

    <div class="row d-flex align-items-start">         
        <div class="col-md-6 d-flex justify-content-center">
            <div class="card shadow p-4 w-75 mt-3">
                <h2 class="text-danger text-center mb-4">Contact Us</h2>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Name:</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email:</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message:</label>
                        <textarea name="message" rows="4" class="form-control" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Send</button>
                </form>

                <div class="text-center mt-3">
                    <a href="home" class="btn btn-outline-primary m-2">Back to Home</a>
                    <a href="about" class="btn btn-outline-success m-2">Go to About Page</a>
                </div>
            </div>
        </div>
  
        <div class="col-md-6">
            <div class="p-4 mt-3 bg-white shadow rounded">
                <h5 class="fw-bold" style="color: #a8462bff;">Address</h5>
                <div class="mb-4"> 
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3922.796348711084!2d123.36318427471194!3d13.36248410633466!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a18c72d49f82a7%3A0x1dd4609b0c3f3806!2sCamarines%20Sur%20Polytechnic%20Colleges!5e0!3m2!1sen!2sph!4v1694765809336!5m2!1sen!2sph" 
                        width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    <p class="mt-2">4434, National Rd, Nabua, Camarines Sur</p>
                </div>

                <h5 class="fw-bold" >Contact Information</h5>
                <div class="text-center">
                    <p class="mb-1 fw-bold" style="color: #FFD700;">College of Computer Studies</p>
                    <p class="mb-1">Camarines Sur Polytechnic Colleges</p>
                    <p class="mb-1">(054) 288-4421 to 23 local 144</p>
                    <p>ccs@cspc.edu.ph</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        console.log("Contact Page Loaded");

        const form = document.querySelector("form");
        form.addEventListener("submit", function(e) {
            e.preventDefault();
            alert("Form submitted successfully!");
        });
    });
</script>
@endsection