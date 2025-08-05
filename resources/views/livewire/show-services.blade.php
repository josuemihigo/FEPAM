<div>
<section class="page-header bg-tertiary">
	<div class="container">
		<div class="row">
			<div class="col-8 mx-auto text-center">
				<h2 class="mb-3 text-capitalize">Departement </h2>
				<ul class="list-inline breadcrumbs text-capitalize" style="font-weight:500">
					<li class="list-inline-item"><a href="{{ route('home') }}">Acceuil</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('servicesPage') }}">Services</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('about')}}">A propos</a>
					</li>
				</ul>
			</div>
		</div>
	</div>

</section>

<section class="section-sm">
	<div class="container">
		<div class="row">
				@foreach ($service as $service)
      			<div class="col-lg-5">
                    <div class="content">
					<h2 >{{ $service->titre }}</h2>
					{{$service->short_description}}

					<hr>
                        <p class="text-justify">
                            {!!  $service->description!!}
                        </p>
					</div>
			    </div>
                @endforeach
			</div>
		</div>
	</div>
</section>
{{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
</div>
