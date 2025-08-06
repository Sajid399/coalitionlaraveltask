<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Page</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div>
        <h1>Create Product</h1>
        <form action="post">
            <div>
                 <label for="name">Product Name</label>
                <input placeholder="Enter Name" type="text" name="name">
            </div>
             <div>
                 <label for="name">Product description</label>
                <input placeholder="description" type="text" name="description">
            </div>
             <div>
                 <label for="name">Product price</label>
                <input placeholder="Enter Name" type="text" name="price">
            </div>
            <button type="submit">submit</button>
        </form>
    </div>
     <hr>

        <h2>All Products</h2>
        <table class="table table-bordered" id="productsTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Edit</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</body>
</html>