{{-- resources/views/shop.blade.php --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>المتجر الإلكتروني</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {font-family: 'Tahoma', sans-serif;}
        .hero {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            color: #fff;
            padding: 60px 20px;
            text-align: center;
        }
        .product-card {
            transition: transform .3s, box-shadow .3s;
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .price {font-size: 18px; font-weight: bold;}
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <span class="navbar-brand fw-bold">🛒 متجري</span>
        <span class="text-white">أفضل المنتجات بأفضل الأسعار</span>
    </div>
</nav>

<section class="hero">
    <h1 class="fw-bold mb-3">مرحباً بك في متجرنا الإلكتروني</h1>
    <p class="lead">تسوق أحدث المنتجات التقنية بسهولة وأمان</p>
</section>

<div class="container my-5">
    <h2 class="text-center mb-5">🛍️ منتجاتنا</h2>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 product-card text-center">
                <span class="badge bg-success position-absolute m-2">جديد</span>
                <img src="https://via.placeholder.com/300" class="card-img-top" alt="هاتف">
                <div class="card-body">
                    <h5 class="card-title">هاتف ذكي</h5>
                    <p class="price text-success">200 $</p>
                    <button class="btn btn-outline-primary w-100">أضف إلى السلة</button>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 product-card text-center">
                <span class="badge bg-warning position-absolute m-2">الأكثر مبيعاً</span>
                <img src="https://via.placeholder.com/300" class="card-img-top" alt="لابتوب">
                <div class="card-body">
                    <h5 class="card-title">لابتوب</h5>
                    <p class="price text-success">750 $</p>
                    <button class="btn btn-outline-primary w-100">أضف إلى السلة</button>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 product-card text-center">
                <span class="badge bg-danger position-absolute m-2">خصم</span>
                <img src="https://via.placeholder.com/300" class="card-img-top" alt="سماعة">
                <div class="card-body">
                    <h5 class="card-title">سماعة</h5>
                    <p class="price text-success">50 $</p>
                    <button class="btn btn-outline-primary w-100">أضف إلى السلة</button>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-4">
    <p class="mb-1">جميع الحقوق محفوظة © {{ date('Y') }}</p>
    <small>تصميم متجر إلكتروني احترافي باستخدام Laravel</small>
</footer>

</body>
</html>