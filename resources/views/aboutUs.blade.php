<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chi siamo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
      <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <div class="navbar-nav">
            <a class="nav-link active" aria-current="page" href="{{route('home')}}">Home</a>
            <a class="nav-link" href="{{route('aboutUs')}}">Chi siamo</a>
            <a class="nav-link" href="{{route('services')}}">Servizi</a>
          </div>
        </div>
      </div>
    </nav>
    <div class="container">
      <div class="row">
        <div class="col-12 text-center">
          <h1>Benvenuto! Qui troverai maggiori informazioni sui nostri docenti</h1>
        </div>
      </div>
    </div>

    <div class="container-fluid">
      <div class="row d-flex justify-content-around align-items-center">
        @foreach ($teachers as $teacher)
          <div class="col-12 col-md-3">
            <div class="card my-5" style="width: 18rem;">
              <img src="https://picsum.photos/200/?{{$teacher['id']}}" class="card-img-top" alt="Immagine docente">
                <div class="card-body">
                  <h5 class="card-title">{{$teacher['name']}} {{$teacher['surname']}}</h5>
                  <p class="card-text">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Assumenda perspiciatis earum velit animi delectus hic ea eaque aperiam! Magni optio repudiandae culpa velit maiores autem perspiciatis ut temporibus iste, inventore veritatis, at assumenda commodi incidunt suscipit tempore sapiente ducimus ratione nisi. Nihil officiis sapiente deserunt ad ab placeat. Voluptatum, ea!</p>
                </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>




















    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>