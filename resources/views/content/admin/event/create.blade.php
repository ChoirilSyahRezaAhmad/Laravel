<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

</head>

<body>
    <div class="row justify-content-center">
        <div class="col-md-8 p-4 shadow-sm rounded-4 my-4 border">
            <form action="{{ route('admin.event.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Nama Event</label>
                    <input type="text" name="title" id="title" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" class="form-control"></textarea>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="category" class="form-label">Kategori</label>
                        <select name="category" id="category" class="form-control">
                            <option value="5k">5K</option>
                            <option value="10k">10K</option>
                            <option value="Marathon">Marathon</option>
                        </select>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="price" class="form-label">Harga Tiket</label>
                        <input type="number" name="price" id="price" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="quota" class="form-label">Kuota</label>
                        <input type="number" name="quota" id="quota" class="form-control">
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="open">Open</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="date" class="form-label">Tanggal Event</label>
                        <input type="datetime-local" name="date" id="date" class="form-control">
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="reg_open_at" class="form-label">Pendaftaran Dibuka Pada</label>
                        <input type="datetime-local" name="reg_open_at" id="reg_open_at" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="reg_close_at" class="form-label">Pendaftaran Ditutup Pada</label>
                        <input type="datetime-local" name="reg_close_at" id="reg_close_at" class="form-control">
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="images" class="form-label">Gambar</label>
                        <input type="file" name="images" id="images" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</body>

</html>
