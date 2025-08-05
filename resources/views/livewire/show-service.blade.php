<div>
    {{-- Do your work, then step back. --}}
    	<div class="container">

    <div class="container test-center">
              <h2>
                A propos de nous
              </h2>
            </div>
            <p>
           $f=1;
           {{ $abouts->description }}
            </p>

        </div>
<section class="page-header bg-tertiary">
	<div class="container">
		<div class="row">
			<div class="col-8 mx-auto text-center">
				<h2 class="mb-3 text-capitalize">Departement </h2>
				<ul class="list-inline breadcrumbs text-capitalize" style="font-weight:500">
					<li class="list-inline-item"><a href="{{ route('home') }}">Home</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('servicesPage') }}">Services</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('servicesPg',['id'=>$service->id]) }}">{{ $service->titre }}</a>
					</li>
				</ul>
			</div>
		</div>
	</div>

</section>

<section class="section-sm">
	<div class="container">
		<div class="row g-5">

			<div class="col-lg-12">
				<div class="content">
					<h2 >{{ $service->titre }}</h2>
					{{$service->short_description}}

					<hr>
                    <img src="{{ asset('/storage/'.$service->image) }}" alt="">
                        <p>
                            {!! $service->description !!}
                        </p>
					</div>
			</div>
		</div>
	</div>
</section>
{{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
</div>

