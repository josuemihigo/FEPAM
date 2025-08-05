<div>


    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
<section class="page-header bg-tertiary">
	<div class="container">
		<div class="row">
			<div class="col-8 mx-auto text-center">
				<h2 class="mb-3 text-capitalize">Contactez-nous </h2>
				<ul class="list-inline breadcrumbs text-capitalize" style="font-weight:500">
					<li class="list-inline-item"><a href="{{ route('home') }}">Acceuil</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('servicesPage') }}">Services</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('about')}}">A propos</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('faq')}}">FAQ</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('contacts')}}">Contacts</a>
					</li>
				</ul>
			</div>
		</div>
	</div>

</section>

<section class="section">
  <div class="container">
    <div class="row justify-content-center mb-5">
      @foreach ($contacts as $k )
        <div class="col-lg-6">
        <div class="section-title text-justify">
            <h2>{{ $k->Bureau }}</h2><hr>
          <p class="text-primary  fw-bold mb-3">Adresses   <br>{{ $k->Adresse }}</p>
          <h3>Contacts</h3>
         Telephone   <br>{{ $k->telephone }}
          <br> E-mails  : <br>
            {{ $k->e_mail }} <br>
            {{ $k->e_mail1 }}
        <hr>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
</div>
