<div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        
        <div class="row g-5 mb-5">
            <div class="col-md-6 col-lg-3">
                <h1 class="text-white mb-4">Your<span class="text-primary">Store</span></h1>
                <p class="mb-4">Get the best gadgets and electronics with the best prices. Quality guaranteed.</p>
                <div class="d-flex pt-2">
                    <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <h5 class="text-white mb-4">Quick Links</h5>
                <a class="btn btn-link text-white-50" href="">About Us</a>
                <a class="btn btn-link text-white-50" href="">Contact Us</a>
                <a class="btn btn-link text-white-50" href="">Our Services</a>
                <a class="btn btn-link text-white-50" href="">Terms & Condition</a>
                <a class="btn btn-link text-white-50" href="">Privacy Policy</a>
            </div>

            <div class="col-md-6 col-lg-3">
                <h5 class="text-white mb-4">Project Gallery</h5>
                <div class="row g-2">
                    <div class="col-4">
                        <img class="img-fluid rounded bg-light p-1" src="{{ asset('customer/img/banner12.png') }}" alt="">
                    </div>
                    <div class="col-4">
                        <img class="img-fluid rounded bg-light p-1" src="{{ asset('customer/img/headphone.png') }}" alt="">
                    </div>
                    <div class="col-4">
                        <img class="img-fluid rounded bg-light p-1" src="{{ asset('customer/img/banner22.png') }}" alt="">
                    </div>
                    </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <h5 class="text-white mb-4">Newsletter</h5>
                <p>Subscribe to get the latest offers.</p>
                <div class="position-relative mx-auto" style="max-width: 400px;">
                    <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5 text-white" type="text" placeholder="Your email" style="border-color: rgba(255,255,255,0.2);">
                    <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                </div>
            </div>
        </div>

        <hr class="mb-4" style="border-color: rgba(255,255,255,0.1);">

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-center bg-light rounded p-4 h-100">
                    <i class="fas fa-map-marker-alt fa-3x text-primary me-3"></i>
                    <div>
                        <h5 class="text-dark mb-0">Our Location</h5>
                        <p class="mb-0 text-muted">123 Street, New York, USA</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-center bg-light rounded p-4 h-100">
                    <i class="fas fa-envelope fa-3x text-primary me-3"></i>
                    <div>
                        <h5 class="text-dark mb-0">Email Us</h5>
                        <p class="mb-0 text-muted">info@example.com</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="d-flex align-items-center bg-light rounded p-4 h-100">
                    <i class="fa fa-phone-alt fa-3x text-primary me-3"></i>
                    <div>
                        <h5 class="text-dark mb-0">Call Us</h5>
                        <p class="mb-0 text-muted">(+012) 3456 7890</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container-fluid copyright bg-dark py-4 border-top border-secondary">
        <div class="container text-center">
            <p class="mb-0">&copy; <a class="text-primary border-bottom" href="#">Your Site Name</a>, All Right Reserved.</p>
        </div>
    </div>
</div>

<style>
    .btn-social {
        margin-right: 5px;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 35px;
        transition: .3s;
    }
    .btn-social:hover {
        color: var(--bs-primary); /* أو اللون البرتقالي الخاص بك */
        background: #FFFFFF;
        border-color: #FFFFFF;
    }
    .btn-link {
        display: block;
        margin-bottom: 5px;
        padding: 0;
        text-align: left;
        color: rgba(255,255,255,0.5);
        font-weight: normal;
        text-transform: capitalize;
        transition: .3s;
        text-decoration: none; 
    }
    .btn-link:hover {
        color: var(--bs-white) !important;
        letter-spacing: 1px;
        box-shadow: none;
    }
</style>
    <!-- Footer End -->


    <!-- Copyright Start -->
    {{-- <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center text-md-start mb-md-0">
                    <span class="text-white"><a href="#" class="border-bottom text-white"><i
                                class="fas fa-copyright text-light me-2"></i>Your Site Name</a>, All right
                        reserved.</span>
                </div>
                <div class="col-md-6 text-center text-md-end text-white">

                    <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                    <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                    <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                    Designed By <a class="border-bottom text-white" href="https://htmlcodex.com">HTML Codex</a>.
                    Distributed By <a class="border-bottom text-white" href="https://themewagon.com">ThemeWagon</a>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('customer/')}}/lib/wow/wow.min.js"></script>
    <script src="{{asset('customer/')}}/lib/owlcarousel/owl.carousel.min.js"></script>
    


    <!-- Template Javascript -->
    <script src="{{asset('customer/')}}/js/main.js"></script>
</body>

</html>