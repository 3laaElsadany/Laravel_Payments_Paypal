<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pay with PayPal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow-lg w-100" style="max-width: 500px;">
    <div class="card-header bg-primary text-white text-center">
      <h4 class="mb-0">Laravel PayPal Integration</h4>
    </div>
    <div class="card-body">

      {{-- Success Message --}}
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      {{-- Error Message --}}
      @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      {{-- Form --}}
      <form action="{{ route('paypal.payment') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="product_name" class="form-label">Product Name</label>
          <input type="text" name="product_name" id="product_name" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="quantity" class="form-label">Quantity</label>
          <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" required>
        </div>

        <button type="submit" class="btn btn-success btn-lg w-100">
          💳 Pay with PayPal
        </button>
      </form>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
