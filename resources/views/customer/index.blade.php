@extends('customer.main')
@section('body')

<div class="container-fluid product py-5">
    <div class="container py-5">
        <div class="tab-class">

            <div class="row g-4">
                <div class="col-lg-4 text-start wow fadeInLeft" data-wow-delay="0.1s">
                    <h1>Our Products</h1>
                </div>

                <div class="col-lg-8 text-end wow fadeInRight" data-wow-delay="0.1s">
                    <ul class="nav nav-pills d-inline-flex text-center mb-5">

                        <li class="nav-item mb-4">
                            <a class="d-flex mx-2 py-2 bg-light rounded-pill active"
                              class="nav-link"
                               href="{{route('userHome')}}">
                                <span class="text-dark" style="width: 130px;">New Arrivals</span>
                            </a>
                        </li>

                        <li class="nav-item mb-4">
                            <a class="d-flex py-2 mx-2 bg-light rounded-pill"
                              class="nav-link"
                               href="{{route('phones')}}">
                                <span class="text-dark" style="width: 130px;">phones</span>
                            </a>
                        </li>

                        <li class="nav-item mb-4">
                            <a class="d-flex mx-2 py-2 bg-light rounded-pill"
                                   class="nav-link"
                               href="{{route('SmartWatches')}}">
                                <span class="text-dark" style="width: 130px;">Smart Watches</span>
                            </a>
                        </li>

                        <li class="nav-item mb-4">
                            <a class="d-flex mx-2 py-2 bg-light rounded-pill"
                              class="nav-link"
                               href="{{route('Laptops')}}">
                                <span class="text-dark" style="width: 130px;">Laptops</span>
                            </a>
                        </li>

                        <li class="nav-item mb-4">
                            <a class="d-flex mx-2 py-2 bg-light rounded-pill"
                               class="nav-link"
                               href="{{route('AirPods')}}">
                                <span class="text-dark" style="width: 130px;">AirPods</span>
                            </a>
                        </li>

                    </ul>
                </div>
            </div>

            <!-- Tabs Content -->
            <div class="tab-content">

                <!-- ============================ TAB 1 (ALL PRODUCTS) ============================ -->
                <div id="tab-1" class="tab-pane fade show active p-0">
                    <div class="row g-4">

                        @foreach ($products as $product)
                        <div class="col-md-6 col-lg-4 col-xl-3">

                            <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">

                                <!-- Product Image -->
                                <div class="position-relative overflow-hidden">
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        class="img-fluid w-100 rounded-top"
                                         alt="Product Image">
                                </div>
                                <div class="text-center rounded-bottom p-4">
                                            <a href="#" class="d-block mb-2">{{ $product->name }}</a>
                                            <a href="#" class="d-block h4">{{ $product->description }}</a>
                                            <p class="mb-3">{{ $product->price }} EGP</p> 
                                        </div>

                                <!-- Product Info + Add to Cart -->
                                <div class="product-item-add border border-top-0 rounded-bottom text-center p-4 pt-0">

                                    <!-- Add to Cart -->
                                    <form action="{{ route('addcart', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4">
                                            <i class="fas fa-shopping-cart me-2"></i>
                                            Add To Cart
                                        </button>
                                    </form>

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div class="d-flex">
                                            <i class="fas fa-star text-primary"></i>
                                            <i class="fas fa-star text-primary"></i>
                                            <i class="fas fa-star text-primary"></i>
                                            <i class="fas fa-star text-primary"></i>
                                            <i class="fas fa-star"></i>
                                        </div>

                                        <div class="d-flex">
                                            <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3">
                                                <span class="rounded-circle btn-sm-square border">
                                                    <i class="fas fa-random"></i>
                                                </span>
                                            </a>

                                            <a href="#" class="text-primary d-flex align-items-center justify-content-center">
                                                <span class="rounded-circle btn-sm-square border">
                                                    <i class="fas fa-heart"></i>
                                                </span>
                                            </a>
                                        </div>

                                    </div>

                                </div>
                                <!-- END product-item-add -->

                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
                <!-- END TAB 1 -->

            </div>
            <!-- END tab-content -->

        </div>
    </div>
</div>
@include('customer.layouts.cart')
@endsection
<script>
document.addEventListener("DOMContentLoaded", function() {
  // حاول تجيب الرابط بطريقة ذكية: لو ضفت id "cartButton" يبقى أضمن
  var cartBtn = document.getElementById("cartButton");

  // لو مفيش id، نبحث عن أي أيقونة عربة التسوق:
  if (!cartBtn) {
    cartBtn = document.querySelector('a .fa-shopping-cart')?.closest('a');
  }

  if (!cartBtn) {
    console.error("Cart button not found. Add id='cartButton' to the cart <a> or ensure .fa-shopping-cart exists.");
    return;
  }

  cartBtn.addEventListener("click", function(e) {
    e.preventDefault();

    var offcanvasEl = document.getElementById("offcanvasCart");
    if (!offcanvasEl) {
      console.error("Offcanvas element with id 'offcanvasCart' not found.");
      return;
    }

    if (typeof bootstrap === 'undefined' || !bootstrap.Offcanvas) {
      console.error("Bootstrap JS not loaded or bootstrap.Offcanvas not available. Make sure bootstrap.bundle.min.js is included.");
      return;
    }

    try {
      var offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl) || new bootstrap.Offcanvas(offcanvasEl);
      offcanvas.show();
    } catch (err) {
      console.error("Error showing offcanvas:", err);
    }
  });
});
</script>


