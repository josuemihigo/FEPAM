<div>
    <section class="page-header bg-tertiary">
	<div class="container">
		<div class="row">
			<div class="col-8 mx-auto text-center">
				<h2 class="mb-3 text-capitalize">Our Services</h2>
				<ul class="list-inline breadcrumbs text-capitalize" style="font-weight:500">
					<li class="list-inline-item"><a href="{{ route('home') }}">Home</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('servicesPage') }}">Services</a>
					</li>
				</ul>
			</div>
		</div>
	</div>

</section>

<section class="section">
	<div class="container">
		<div class="row justify-content-center">
			@foreach ($orphel as $orp)
                <div class="icon-box-item text-center col-lg-4 col-md-6 mb-4">
				<div class="rounded shadow py-5 px-4">
					<div class="img">
                        <img class="img-thumbnail" src="{{asset('/storage/'. $orp->image) }}" alt="">
                    </div>
					<h3 class="mb-3">{{ $orp->nom }}</h3>
					<p class="mb-4">  {{ $orp->description }}</p>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('Orphelin',['id'=>$orp->id]) }}">voir Details
                        <i class="las la-arrow-right ms-1"></i></a>
				</div>
			</div>
            @endforeach

		</div>
	</div>
</section>
    {{-- Be like water. --}}
</div>
