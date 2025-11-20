{{-- memanggil file template --}}
@extends('templates.app')

{{-- mengisi yield --}}
@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success w-100">
            {{ Session::get('success') }} <b>Selamat datang, {{Auth::user()->name}}</b>
        </div>
    @endif
    @if (Session::get('logout'))
        <div class="alert alert-warning w-100">
            {{ Session::get('logout') }}
        </div>

    @endif
    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle w-100 d-flex align-items-center" type="button" id="dropdownMenuButton"
            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
            <i class="fa-solid fa-location-dot me-2"></i> Bogor
        </button>
        <ul class="dropdown-menu w-100x " aria-labelledby="dropdownMenuButton">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
        </ul>
    </div>

    <div id="carouselExampleIndicators" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init >
        <div class="carousel-indicators">
            <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="2"
                aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://tse1.mm.bing.net/th/id/OIP.Be_ckqMhh6sj1dRVMHcv2wHaDt?rs=1&pid=ImgDetMain&o=7&rm=3"
                    style="height: 400px" class="d-block w-100" alt="Wild Landscape" />
            </div>
            <div class="carousel-item">
                <img src="https://th.bing.com/th/id/R.03e4daaed42caf1eea339a9c2a5ae3dc?rik=VetYLnYRC7tkYA&riu=http%3a%2f%2fwww.impawards.com%2ftv%2fposters%2fextraction_netflix_ver3_xlg.jpg&ehk=g87283C2Zhs50Ov6ZVBrzGGn7v1nuR%2faJMIScr7W7y8%3d&risl=&pid=ImgRaw&r=0" style="height: 400px" class="d-block w-100"
                    alt="Camera" />
            </div>
            <div class="carousel-item">
                <img src="https://tse3.mm.bing.net/th/id/OIP.ONPlIx3-ndDmWh_a8Ofl5AHaDV?rs=1&pid=ImgDetMain&o=7&rm=3" style="height: 400px" class="d-block w-100"
                    alt="Exotic Fruits" />
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselExampleIndicators"
            data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselExampleIndicators"
            data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="d-flex justify-content-between container mt-4">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-clapperboard"></i>
            <h5 class="mt-2">Sedang Tayang</h5>
        </div>
        <div>
            <a href="{{route('home.movies')}}" class="btn btn-warning rounded-pill">semua <i class="fa-solid fa-angle-right"></i></a>
        </div>
    </div>

    <div class="d-flex gap-2 container">
        <button type="button" class="btn btn-outline-primary rounded-pill" data-mdb-ripple-init
            data-mdb-ripple-color='dark'> Semua film </button>
        <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init
            data-mdb-ripple-color='dark'> xxi </button>
        <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init
            data-mdb-ripple-color='dark'> cinepolis </button>
        <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init
            data-mdb-ripple-color='dark'> imax </button>
    </div>

    <div class="mt-3 d-flex justify-content-center container gap-2">
        @foreach ($movies as $movie)

        {{-- card 1 --}}
        <div class="card" style="width: 18rem;">
            <img src="{{asset('storage/'. $movie['poster'])}}"
                alt="" class="card-img-top" width="100%" height="350px" style="object-fit: cover;">
            <div class="card-body text-center p-2">
                <a href="{{route ('schedules.detail', $movie['id']) }}" class="btn btn-primary w-100 fw-bold text-warning">Beli Tiket</a>
            </div>
        </div>
        @endforeach

    </div>
    <footer class="bg-body-tertiary text-center text-lg-start mt-4">
  <!-- Copyright -->
  <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
    © 2025 TixID:
    <a class="text-body" href="https://mdbootstrap.com/">MDBootstrap.com</a>
  </div>
  <!-- Copyright -->
</footer>
@endsection
