<div>
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}

  <section class=" layout_padding">
    <div class="container  ">

      <div class="row">
        <div class="col-md-6 ">
          <div class="img-box">
            <img src="{{ asset('/storage/'.$about->image) }}" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>
                Nous sommes Fepam
              </h2>
            </div>
            <p>
              {!! $about->description !!}
            </p>
            <hr>
            <a href="{{ route('home') }}">
              retour
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
