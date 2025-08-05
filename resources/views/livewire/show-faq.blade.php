<div>

    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
<section class="page-header bg-tertiary">
	<div class="container">
		<div class="row">
			<div class="col-8 mx-auto text-center">
				<ul class="list-inline breadcrumbs text-capitalize" style="font-weight:500">
					<li class="list-inline-item"><a href="{{ route('home') }}">Acceuil</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('servicesPage') }}">Services</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('about')}}">A propos</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{ route('faq')}}">FAQ</a>
					</li>
				</ul>
			</div>
		</div>
	</div>

</section>

<section class="section">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-6">
        <div class="section-title text-center">
          <h1>Questions fréquemment posées</h1>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="accordion accordion-border-bottom" id="accordionFAQ">
            <div class="accordion-item">
            <h2 class="accordion-header accordion-button h5 border-0 active"
              id="heading-ebd23e34fd2ed58299b32c03c521feb0b02f19d9" type="button" data-bs-toggle="collapse"
              data-bs-target="#collapse-ebd23e34fd2ed58299b32c03c521feb0b02f19d9" aria-expanded="true"
              aria-controls="collapse-ebd23e34fd2ed58299b32c03c521feb0b02f19d9">
			  {{ $faq2->question }}
            </h2>
            <div id="collapse-ebd23e34fd2ed58299b32c03c521feb0b02f19d9"
              class="accordion-collapse collapse border-0 show"
              aria-labelledby="heading-ebd23e34fd2ed58299b32c03c521feb0b02f19d9" data-bs-parent="#accordionFAQ">
              <div class="accordion-body py-0 content">

                {{  $faq2->reponse}}
                </div>
            </div>
          </div>
         @foreach ($faq as $k)
             <div class="accordion-item">
            <h2 class="accordion-header accordion-button h5 border-0 "
              id="heading-4b82be4be873c8ad699fa97049523ac86b67a8bd" type="button" data-bs-toggle="collapse"
              data-bs-target="#collapse-4b82be4be873c8ad699fa97049523ac86b67a8bd" aria-expanded="false"
              aria-controls="collapse-4b82be4be873c8ad699fa97049523ac86b67a8bd">
              {{ $k->question }}
            </h2>
            <div id="collapse-4b82be4be873c8ad699fa97049523ac86b67a8bd" class="accordion-collapse collapse border-0 "
              aria-labelledby="heading-4b82be4be873c8ad699fa97049523ac86b67a8bd" data-bs-parent="#accordionFAQ">
              <div class="accordion-body py-0 content">
               {{$k->reponse}}
            </div>
            </div>
          </div>
         @endforeach

        </div>
      </div>
    </div>
  </div>
</section>

</div>
