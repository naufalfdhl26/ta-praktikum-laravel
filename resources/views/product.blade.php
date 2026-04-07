<!DOCTYPE html>
<html>
<head>
    <title>Product</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Product</th>
                <th>Harga</th>
                <th>Category</th>
                <th>Brand</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $product->nama_product }}</td>
                    <td>{{ $product->harga }}</td>
                    <td>{{ $product->category->nama_category }}</td>
                    <td>{{ $product->brand->nama_brand }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
