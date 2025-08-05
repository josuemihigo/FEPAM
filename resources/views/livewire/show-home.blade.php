<nav>

    <section class="slider_section ">
      <div id="customCarousel1" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>
                       Fepam Fuuvi
                    </h1>
                    <p>
                      {!!  $abouts->description !!}
                    </p>
                    <div class="btn-box">
                      <a href="" class="btn1">
                        Faire un Don
                      </a>
                    </div>
                  </div>
                </div>
                 <div class="col-md-5 col-lg-6 ">
                    <img class=" img-thumbnail"  src="{{ asset('/storage/'.$abouts->image) }}" alt="">
                </div>
              </div>
            </div>
          </div>
          @foreach ($about as $k)
            <div class="carousel-item ">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>
                      FEPAM fuuvi
                    </h1>
                    <p>
                     {!! $k->description !!}
                    </p>
                    <div class="btn-box">
                      <a href="" class="btn1">
                        Faire une Don
                      </a>
                    </div>
                  </div>
                </div>
                <div class="col-md-5 col-lg-6 ">
                    <img class="img-thumbnail" src="{{ asset('/storage/'.$k->image) }}" alt="">
                </div>
              </div>
            </div>
          </div>
          @endforeach>
        </div>
        <div class="container">
          <ol class="carousel-indicators">
            <li data-target="#customCarousel1" data-slide-to="{{ $i=0 }}" class="active"></li>
            @foreach ($about as $k )
              <li data-target="#customCarousel1" data-slide-to="{{ $i++ }}"></li>
            @endforeach
          </ol>
        </div>
      </div>

    </section>
    <!-- end slider section -->

  <!-- offer section -->

  <section class="offer_section layout_padding-bottom">
    <div class="offer_container">
      <div class="container ">
        <div class="row">
          @foreach ($orphelins as $orph )
            <div class="col-md-6  ">
            <div class="box ">
              <div class="">
                <img class=" img-box" src="{{ asset('/storage/'.$orph->image) }}" alt="">
              </div>
              <div class="detail-box text-center">
                <h5>
                  {{ $orph->nom}}
                </h5>
                    <p>Date d entrée </p> <br>
                    <span>{{ $orph->date_entree }}</span>
                    <a href="{{ route('Orphelin',['id'=>$orph->id]) }}">Voir Details

                    <g>
                      <g>
                        <path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248
                     c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" />
                      </g>
                    </g>
                    <g>
                      <g>
                        <path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48
                     C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064
                     c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4
                     C457.728,97.71,450.56,86.958,439.296,84.91z" />
                      </g>
                    </g>
                    <g>
                      <g>
                        <path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296
                     c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" />
                      </g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                  </svg>
                </a>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4   detail-box text-center ">
                 <a href="{{ route('Orphelins') }}"> Autres orphelins

                    <g>
                      <g>
                        <path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248
                     c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" />
                      </g>
                    </g>
                    <g>
                      <g>
                        <path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48
                     C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064
                     c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4
                     C457.728,97.71,450.56,86.958,439.296,84.91z" />
                      </g>
                    </g>
                    <g>
                      <g>
                        <path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296
                     c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" />
                      </g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                    <g>
                    </g>
                  </svg>
                </a>

            </div>
            <div class="col-md-4"></div>

        </div>
    </div>
    </div>
  </section>

  <!-- end offer section -->

  <!-- food section -->

  <section class="food_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Nos services/Departements
        </h2>
      </div>

      <div class="filters-content">
        <div class="row grid">
       @foreach ($service as $servv)
               <div class="col-sm-6 col-lg-4 all pizza">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="{{asset('/storage/'.$servv->image) }}" class="image-fill" alt="">
                </div>
                <div class="detail-box">
                  <h5>
                {{ $servv->titre }}
                </h5>
                  <p>
                   {{  $servv->short_description }}
                  </p>
                  <div class="options">
                    <h6>

                    </h6>
                    <a href="{{ route('servicesPg',['id'=>$servv->id]) }}">
                      <i class="fa fa-eercast" aria-hidden="true"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
       @endforeach
           <div class="col-sm-6 col-lg-4 all pizza">
            <div class="box">
              <div>
                    <div class="detail-box bg-yellow-500">
                  <h5>
                </h5>
                <a  class="btn-box" href="{{ route('servicesPage')}}">
              Read More</a>
                  <p>
                  </p>

                </div>
              </div>
            </div>
          </div>
         </div>
      </div>
    </div>
  </section>


  <!-- end food section -->

  <!-- about section -->

  <section class="about_section layout_padding">
    <div class="container  ">

      <div class="row">
        <div class="col-md-6 ">
          <div class="img-box">
            <img src="{{asset('/storage/'.$abouts->image)}}" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>
                A propos de nous
              </h2>
            </div>
            <p>
              {!!$abouts->description!!}}
            </p>
            <a href="{{ route('aboutpage',['id'=>$abouts->id]) }}">
              Read More
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end about section -->


  <!-- client section -->

   <section class="client_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container heading_center psudo_white_primary mb_45">
        <h2>
          Administration
        </h2>
      </div>
      <div class="carousel-wrap row ">
        <p>Rencontrez notre équipe dévouée au travail </p>
        <div class="owl-carousel client_owl-carousel">
         @foreach ($team as $teams)
          <div class="item">
            <div class="box">
              <div class="detail-box">
                <h6>
                 {{$teams->nom}}
                </h6>
                <p>
                 {{ $teams->description }}
                </p>

                <p>
                 {{ $teams->poste }}
                </p>
              </div>
              <div class="img-box">
                <img src="{{ asset('/storage/'.$teams->image) }}" alt="" class="box-img">
              </div>
            </div>
          </div>

         @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- end client section -->

</nav>
