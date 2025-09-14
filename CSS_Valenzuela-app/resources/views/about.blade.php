@extends('layout')

@section('title', 'About Page')

@section('content')
<div class="about-page>
 
    <div class="text-center mb-5 pt-5">
        <h1 class="fw-bold" style="color: #FFD700;">About Us</h1> <br>
    </div>
 
    <h2 class="text-center mb-4 text-dark">Programs Offered</h2>
    <div class="row text-center text-dark px-4">
 
        <div class="col-md-3 mb-4">
            <img src="https://ccs.cspc.edu.ph/wp-content/uploads/2022/08/Screen-Shot-2022-08-10-at-8.13.10-PM-e1660133802554-530x350.png" 
                 alt="Computer Science" class="img-fluid rounded mb-3 shadow">
            <h5 class="text-primary">Computer Science</h5>
            <p>The BS Computer Science program focuses on computing concepts, algorithms, 
               and developing solutions for complex problems in software and applications.</p>
        </div>
 
        <div class="col-md-3 mb-4">
            <img src="https://ccs.cspc.edu.ph/wp-content/uploads/2022/08/Screen-Shot-2022-08-10-at-8.11.20-PM-e1660133973550-530x350.png" 
                 alt="Information Technology" class="img-fluid rounded mb-3 shadow">
            <h5 class="text-primary">Information Technology</h5>
            <p>The BSIT program trains students in hardware, software, and IT infrastructure, 
               preparing them to design and manage organizational technology solutions.</p>
        </div>
 
        <div class="col-md-3 mb-4">
            <img src="https://ccs.cspc.edu.ph/wp-content/uploads/2022/08/Screen-Shot-2022-08-10-at-8.14.05-PM-e1660134168432-530x350.png" 
                 alt="Information Systems" class="img-fluid rounded mb-3 shadow">
            <h5 class="text-primary">Information Systems</h5>
            <p>The BSIS program emphasizes applying IT in organizations, focusing on tools, 
               strategies, and systems that support business processes.</p>
        </div>
 
        <div class="col-md-3 mb-4">
            <img src="https://ccs.cspc.edu.ph/wp-content/uploads/2022/08/Screen-Shot-2022-08-10-at-8.26.20-PM-e1660134414658-530x350.png" 
                 alt="Library Information Science" class="img-fluid rounded mb-3 shadow">
            <h5 class="text-primary">Library Information Science</h5>
            <p>The BLIS program develops skills in managing information resources in 
               both digital and traditional formats for libraries and research institutions.</p>
        </div>

    </div>
 
    <div class="text-center mt-auto pb-5">
        <a href="home" class="btn btn-outline-primary m-2">Back to Home</a>
        <a href="contact" class="btn btn-outline-warning m-2" style="color:#FFD700; border-color:#FFD700;">Go to Contact Page</a>
    </div>

</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        console.log("About Page Loaded");
    });
</script>
@endsection
