
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Contato</title>
  </head>
  <body>
    <div class="container mt-2">
        <div class="row justify-content-lg-center">
            <div class="col-12 col-lg-9">
                <div class="bg-white border rounded shadow-sm overflow-hidden">
                   <form action="{{ route('contact.sendEmail') }}" method="post">
                    @csrf
                        <div class="row gy-4 gy-xl-5 p-4 p-xl-5">
                            <div class="col-12">
                                <label for="">Nome</label>
                                <input type="text" name="name" id="" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="">Email</label>
                                <input type="email" name="email" id="" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="">Telefone</label>
                                <input type="text" name="phone" id="" class="form-control">
                            </div>
                             <div class="col-12">
                                <label for="">Mensagem</label>
                                <textarea name="message" class="form-control" id=""></textarea>
                            </div>
                            <input type="submit" value="ENVIAR MENSAGEM" class="btn btn-success">
                        </div>
                   </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>