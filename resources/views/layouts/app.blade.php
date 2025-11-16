<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pet Adoption')</title>
    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 70px; }

        /* Breadcrumb styling */
        .breadcrumb-bg { 
            background-color: #f8f9fa; 
            padding: 10px 15px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
        }

        /* Navbar enhancements */
        .navbar {
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
            background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
        }

        .navbar .nav-link {
            color: #fff;
            transition: 0.3s;
        }

        .navbar .nav-link:hover {
            text-decoration: underline;
        }

        .navbar .active-link {
            font-weight: 600;
            border-bottom: 2px solid #fff;
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: bold;
            font-size: 1.4rem;
        }

        .btn-outline-primary {
            border-radius: 50px;
            font-weight: bold;
            padding: 0.4rem 1.2rem;
        }
    </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="{{ route('landing') }}">PetAdopt</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('pets.*') ? 'active-link' : '' }}" href="{{ route('pets.index') }}">Pets</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('breeds.*') ? 'active-link' : '' }}" href="{{ route('breeds.index') }}">Breeds</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('adopters.*') ? 'active-link' : '' }}" href="{{ route('adopters.index') }}">Adopters</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('about') ? 'active-link' : '' }}" href="{{ route('about') }}">About</a>
        </li>
      </ul>
      <a class="btn btn-outline-primary" href="{{ route('pets.create') }}">Add a Pet</a>
    </div>
  </div>
</nav>

<!-- Page Breadcrumb & Title -->
<div class="container my-3">
    @if(View::hasSection('breadcrumb'))
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-bg">
                @yield('breadcrumb')
            </ol>
        </nav>
    @endif

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Page Content -->
    @yield('content')
</div>

<!-- Footer -->
<footer class="bg-light text-center py-3 mt-5 shadow-sm">
    &copy; {{ date('Y') }} PetAdopt. All rights reserved. | Created by Ban Kage
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
