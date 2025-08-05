<div>
    {{-- If you look to others for fulfillment, you will never truly be fulfilled. --}}

<section class="page-header bg-tertiary">
	<div class="container">
		<div class="row">
			<div class="col-8 mx-auto text-center">
				<h2 class="mb-3 text-capitalize">Articles</h2>
				<ul class="list-inline breadcrumbs text-capitalize" style="font-weight:500">
					<li class="list-inline-item"><a href="{{ route('home') }}">Acceuil</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{route('article')}})">Articles</a>
					</li>
					<li class="list-inline-item">/ &nbsp; <a href="{{route('article')}})">Articles</a>
					</li>
				</ul>
			</div>
		</div>
	</div>

</section>

<section class="section">
	<div class="container">
		<div class="row">
			<div class="col-lg-9">
				<article class="blog-post">
                    <div class="post-slider slider-sm rounded">
                        <img loading="lazy" class="img-responsive card-img " decoding="async" src="{{ asset('/storage/'.$art->image) }}" alt="Post Thumbnail">
                    </div>
                    <div class="pt-4">
                        <p class="mb-3">{{ $art->updated_at->locale('fr')->translatedFormat('d F Y') }}</p>
                        <h2 class="h4"><a class="text-black" href="{{ route('articlepage',['id'=>$art->id]) }}">{{ $art->titre }}</a></h2>
                        <p> {{  $art->short_description}} </p> <a href="{{ route('articlepage',['id'=>$art->id]) }}" class="text-primary fw-bold" aria-label="Read the full article by clicking here">Voir Plus</a>
                    </div>
                </article>
                <div class="row">
                    <div class='col-lg-12'>
                          <h3 class="mb-3 text-capitalize text-center">Articles</h3> <strong><hr></strong>
                    </div>
               @foreach ($articles as $artic)
                     <div class="col-lg-3">
                    <article class="blog-post">
                        <div class="post-slider slider-sm rounded">
                            <img loading="lazy"  class="img-thumbnail1" decoding="async" src="{{ asset('/storage/'.$artic->image) }}" alt="{{ $artic->titre }}" width="420" height="280">
                        </div>
                        <div class="pt-4">
                            <p class="mb-3">{{ $artic->create_at }}</p>
                            <h2 class="h4"><a class="text-black" href="{{ route('article',['id'=>$artic->id]) }}">{{ $artic->titre }}</a></h2>
                            <p>{{ $artic->titre }} …</p>
                            <a href="{{ route('article',['id'=>$artic->id]) }}" class="text-primary fw-bold" aria-label="Read the full article by clicking here">
                                Voir Plus
                            </a>
                        </div>
                    </article>
                </div>
               @endforeach
			</div>
			</div>
            <div  class="col-lg-3">
                <div class="widget widget-categories">
                    <h5 class="widget-title"><span>Description</span></h5>
                    <ul class="list-unstyled widget-list">
                        <li><a href="#!">services <small class="ml-auto"> ({{ $serv }})</small></a>
                        </li>
                        <li><a href="#!">Orphelins <small class="ml-auto">({{ $orphelins }})</small></a>
                        </li>
                        <li><a href="#!">Articles <small class="ml-auto">({{ $articlescount }})</small></a>
                        </li>
                    </ul>
                </div>
                <!-- tags -->
                <div class="widget widget-tags">
                    <h4 class="widget-title"><span>Tags</span></h4>
                    <ul class="list-inline widget-list widget-list-inline taxonomies-list">
                        <li class="list-inline-item"><a href="#!">Booth</a>
                        </li>
                        <li class="list-inline-item"><a href="#!">City</a>
                        </li>
                        <li class="list-inline-item"><a href="#!">Image</a>
                        </li>
                        <li class="list-inline-item"><a href="#!">New</a>
                        </li>
                        <li class="list-inline-item"><a href="#!">Photo</a>
                        </li>
                        <li class="list-inline-item"><a href="#!">Seasone</a>
                        </li>
                        <li class="list-inline-item"><a href="#!">Video</a>
                        </li>
                    </ul>
                </div>
                <div class="widget">
                    <h5 class="widget-title"><span>Latest Article</span></h5>
                    <!-- post-item -->
                    @foreach ($articles as $k)
                        <ul class="list-unstyled widget-list">
                            
                        <li class="d-flex widget-post align-items-center">
                            <a class="text-black" href="/blog/elements/">
                                <div class="widget-post-image flex-shrink-0 me-3">
                                    <img class="rounded" class="card-thumbnail card-img" loading="lazy" decoding="async" src="{{ asset('/storage/'.$k->image) }}" alt="{{ $k->titre }}">
                                </div>
                            </a>
                            <div class="flex-grow-1">
                                <h5 class="h6 mb-0"><a class="text-black" href="blog-details.html">{{ $k->titre }}</a></h5>
                                <small{{ $k->create_at }}</small>
                            </div>
                        </li>
                    </ul>
                    @endforeach
                </div>
            </div>
		</div>
	</div>
</section>
</div>
