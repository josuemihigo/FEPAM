<div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
    <div class="section">
        <div class="container">
            <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="mb-5">
                <h2 class="mb-4" style="line-height:1.5">FEPAM FFUVI :Enfants de parents du Monde.</h2>
                <span>15 March 2020 <span class="mx-2">/</span> </span>
                <p class="list-inline-item">Home : <a href="{{ route('home') }}" class="ml-1">Acceuil </a>
                </p>
                <p class="list-inline-item">orpat : <a href="/" class="ml-1">liste </a> ,<a href="{{ route('Orphelins') }}"
                    class="ml-1">{{$orp->nom}} </a>
                </p>
                </div>
                                <div class="content">


                </div>
            </div>
            </div>
        </div>
        </div>
<div class="section">

        <div class="container">
		    <div class="row justify-content-center">
                <div class="col-lg-9 ">
                   <div class='mb-5 '>
                        <h2 class="mb-4" style="line-height:1.5">
                            {{$orp->nom }}
                        </h2>
                        <span>{{ now() }} <span class="mx-2">/</span> </span>
                        <p class="list-inline-item">Né(e) le: <span> {{ $orp->age }} </span>
                        </p>
                        <p class="list-inline-item">En provenance de : {{ $orp->provenance}} </p>
                     </div>
                    <div class="mb-5">
                        <img src="{{ asset('/storage/'.$orp->image) }}" alt="$orp->nom">
                        <h4 id="heading-example">Description</h4>
                            <p> {{ $orp->description }}
                            </p>
                                <p> </p>
                                <h4 id="heading-example">Etudes Faites</h4>
                                <p>{{$orp->ecole}}</p>
                    </div>
                </div>
                    <div  class="col-lg-3">
                        <div class="widget widget-categories">
                            <h5 class="widget-title"><span>Description</span></h5>
                            <ul class="list-unstyled widget-list">
                                <li><a href="#!">services <small class="ml-auto"> ({{ $serv }})</small></a>
                                </li>
                                <li><a href="#!">Orphelins <small class="ml-auto">({{ $orphels }})</small></a>
                                </li>
                                <li><a href="#!">Articles <small class="ml-auto">({{ $articleslistes }})</small></a>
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
                            <ul class="list-unstyled widget-list">
                                <li class="d-flex widget-post align-items-center">
                                    <a class="text-black" href="/blog/elements/">
                                        <div class="widget-post-image flex-shrink-0 me-3">
                                            <img class="rounded" loading="lazy" decoding="async" src="images/blog/post-4.jpg" alt="Post Thumbnail">
                                        </div>
                                    </a>
                                    <div class="flex-grow-1">
                                        <h5 class="h6 mb-0"><a class="text-black" href="blog-details.html">Elements That You Can  To Create A New Post On This Template.</a></h5>
                                        <small>March 15, 2020</small>
                                    </div>
                                </li>
                            </ul>
                            <ul class="list-unstyled widget-list">
                                <li class="d-flex widget-post align-items-center">
                                    <a class="text-black" href="/blog/post-1/">
                                        <div class="widget-post-image flex-shrink-0 me-3">
                                            <img class="rounded" loading="lazy" decoding="async" src="images/blog/post-1.jpg" alt="Post Thumbnail">
                                        </div>
                                    </a>
                                    <div class="flex-grow-1">
                                        <h5 class="h6 mb-0"><a class="text-black" href="blog-details.html">Cheerful Loving Couple Bakers Drinking Coffee</a></h5>
                                        <small>March 14, 2020</small>
                                    </div>
                                </li>
                            </ul>
                            <ul class="list-unstyled widget-list">
                                <li class="d-flex widget-post align-items-center">
                                    <a class="text-black" href="/blog/post-2/">
                                        <div class="widget-post-image flex-shrink-0 me-3">
                                            <img class="rounded" loading="lazy" decoding="async" src="images/blog/post-2.jpg" alt="Post Thumbnail">
                                        </div>
                                    </a>
                                    <div class="flex-grow-1">
                                        <h5 class="h6 mb-0"><a class="text-black" href="blog-details.html">Cheerful Loving Couple Bakers Drinking Coffee</a></h5>
                                        <small>March 14, 2020</small>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
  </div>
</div>
</div>
