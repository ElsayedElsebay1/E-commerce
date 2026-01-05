<div class="offcanvas offcanvas-end " data-bs-scroll="true" tabindex="-1" id="offcanvasCart" aria-labelledby="My Cart" aria-modal="true" role="dialog">
    <div class="offcanvas-header justify-content-center">
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="order-md-last">
        <h4 class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-primary">Your cart</span>
          <span class="badge bg-primary rounded-pill">
              {{ optional($cart->items ?? null)->count() ?? 0 }}
          </span>        </h4>
        <ul class="list-group mb-3">
            @foreach ($cart->items as $cartitem)
                
         
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">{{$cartitem->product->name}}</h6>
              <small class="text-body-secondary">Q={{$cartitem->qunatity}}</small>

              <div class="d-flex align-items-center gap-2">

  <!-- زر النقص -->
  <form action="{{ route('cart.decrease',$cartitem->product->id) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-sm btn-danger">-</button>
  </form>

  <!-- الكمية -->
  <span class="fw-bold">{{ $cartitem->qunatity }}</span>

  <!-- زر الزيادة -->
  <form action="{{ route('cart.increase', $cartitem->product->id) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-sm btn-success">+</button>
  </form>

</div>

            </div>
            <span class="text-body-secondary">{{$cartitem->product->price}}</span>
          </li>
          @endforeach
     
        </ul>
        <form action="{{route('createOrder')}}" method="POST">
          @csrf
         <button class="w-100 btn btn-primary btn-lg" type="submit">Continue to Checkout</button>
        </form>
      </div>
    </div>
  </div>