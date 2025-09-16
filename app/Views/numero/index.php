<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

  <div class="container">
    <h3>HOOLA</h3>
    <form action="<?= base_url('enviar') ?>" method="POST">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 p-3">
            <div class="form-floating">
              <input type="number" class="form-control" name="numero" id="numero">
              <label for="numero" >Numero</label>
            </div>
          </div>
          <div class="col-md-6 p-3">
            <div class="form-floating">
              <input type="text" class="form-control" name="mensaje" id="mensaje">
              <label for="mensaje" >Mensaje</label>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer text-end">
        <button type="submit" class="btn btn-primary">Enviar</button>
      </div>
    </div>
  </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>