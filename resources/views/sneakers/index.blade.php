@extends('layouts.app')

@section('content')
<style>
  :root {
    --accent: #d84315;
    --accent-hover: #ff5722;
    --card: #121212;
    --border: #222222;
    --muted: #888888;
    --ink: #ffffff;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .hero {
    min-height: 80vh;
    display: flex;
    align-items: center;
    padding: 0 80px;
    background: radial-gradient(circle at right, #1a1010 0%, #000 70%);
    gap: 60px;
    animation: fadeUp .6s ease-out;
  }

  .hero__text { flex: 1; }
  .hero__tag { font-size: .75rem; color: var(--accent); letter-spacing: 2px; text-transform: uppercase; margin-bottom: 10px; font-weight: bold; }
  .hero__title { font-size: clamp(2.5rem, 5vw, 4.5rem); color: #fff; line-height: 1; margin-bottom: 20px; font-weight: 800; }
  .hero__desc { color: var(--muted); line-height: 1.6; max-width: 450px; margin-bottom: 30px; }
  .hero__price { font-size: 2.5rem; color: #fff; font-weight: bold; margin-bottom: 15px; }

  .size-label {
    font-size: 11px;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
  }

  .size-selector {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
  }

  .size-selector input[type="radio"] { display: none; }

  .size-selector .size-btn {
    display: inline-block;
    padding: 8px 14px;
    border: 1px solid #444;
    border-radius: 6px;
    color: #ccc;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.2s;
    min-width: 48px;
    text-align: center;
  }

  .size-selector input[type="radio"]:checked + .size-btn {
    border-color: var(--accent);
    color: #fff;
    background: var(--accent);
  }

  .size-selector .size-btn:hover {
    border-color: var(--accent);
    color: #fff;
  }

  .btn-primary {
    background: var(--accent);
    color: #fff;
    padding: 16px 35px;
    border-radius: 5px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    transition: 0.3s;
    border: none;
    cursor: pointer;
    text-transform: uppercase;
  }
  .btn-primary:hover { background: var(--accent-hover); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(216, 67, 21, 0.3); }

  .hero__image { flex: 1; display: flex; justify-content: center; }
  .hero__image img {
    width: 100%;
    max-width: 550px;
    filter: drop-shadow(0 20px 50px rgba(216, 67, 21, 0.2));
    transform: rotate(-5deg);
    transition: 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }
  .hero__image img:hover { transform: rotate(0deg) scale(1.05); }

  .section { padding: 80px 40px; background: #000; min-height: 40vh; }
  .section__title { color: #fff; font-size: 2.5rem; margin-bottom: 40px; text-align: left; font-weight: 700; border-left: 4px solid var(--accent); padding-left: 20px; }
  .section__title span { color: var(--accent); }

  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    max-width: 1300px;
    margin: 0 auto;
  }

  .product-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 20px;
    transition: 0.3s;
    position: relative;
    display: flex;
    flex-direction: column;
  }
  .product-card:hover { border-color: var(--accent); transform: translateY(-10px); }

  .product-card__img { width: 100%; height: 200px; object-fit: contain; margin-bottom: 15px; transition: 0.3s; }
  .product-card:hover .product-card__img { transform: scale(1.1); }

  .product-card__brand { color: var(--accent); font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }
  .product-card__name { color: #fff; font-size: 1.2rem; margin: 5px 0; font-weight: 600; min-height: 3rem; }
  .product-card__footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 15px; border-top: 1px solid #222; }
  .product-card__price { color: #fff; font-size: 1.3rem; font-weight: bold; }

  .card-sizes {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin: 8px 0 12px;
  }

  .card-sizes input[type="radio"] { display: none; }

  .card-sizes .size-btn-sm {
    display: inline-block;
    padding: 5px 10px;
    border: 1px solid #444;
    border-radius: 5px;
    color: #aaa;
    font-size: 11px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.2s;
    text-align: center;
  }

  .card-sizes input[type="radio"]:checked + .size-btn-sm {
    border-color: var(--accent);
    color: #fff;
    background: var(--accent);
  }

  .card-sizes .size-btn-sm:hover {
    border-color: var(--accent);
    color: #fff;
  }

  .btn-cart-sm {
    background: transparent;
    color: #fff;
    border: 1px solid #fff;
    padding: 8px 15px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
  }
  .btn-cart-sm:hover { background: #fff; color: #000; }

  .admin-actions {
    position: absolute;
    top: 15px;
    right: 15px;
    display: flex;
    gap: 8px;
    z-index: 10;
  }
  .btn-edit { background: rgba(255,255,255,0.1); color: #fff; padding: 6px; border-radius: 6px; text-decoration: none; font-size: 14px; border: 1px solid rgba(255,255,255,0.2); }
  .btn-edit:hover { background: var(--accent); border-color: var(--accent); }
</style>

@php
  $tallasMap = [
    'Hombres' => ['25', '25.5', '26', '26.5', '27', '27.5', '28', '28.5', '29', '29.5', '30'],
    'Mujeres' => ['22', '22.5', '23', '23.5', '24', '24.5', '25', '25.5', '26', '26.5'],
    'Niños'   => ['14', '15', '16', '17', '18', '19', '20', '21', '22', '23'],
  ];
@endphp

{{-- ── HERO (Producto Principal) ── --}}
@forelse($sneakers->take(1) as $hero)
  @php $tallasHero = $tallasMap[$hero->categoria] ?? []; @endphp
  <section class="hero">
    <div class="hero__text">
      <p class="hero__tag">{{ $hero->marca }} — {{ $hero->categoria }}</p>
      <h1 class="hero__title">{{ $hero->nombre }}</h1>
      <p class="hero__desc">{{ Str::limit($hero->descripcion, 150) }}</p>
      <p class="hero__price">${{ number_format($hero->precio, 2) }}</p>

      <form action="{{ route('cart.add', $hero->id) }}" method="POST">
        @csrf
        @if(count($tallasHero))
          <p class="size-label">Selecciona tu talla (MX)</p>
          <div class="size-selector">
            @foreach($tallasHero as $t)
              <label>
                <input type="radio" name="talla" value="{{ $t }}" required>
                <span class="size-btn">{{ $t }}</span>
              </label>
            @endforeach
          </div>
        @endif
        <button type="submit" class="btn-primary">Añadir al Carrito</button>
      </form>
    </div>
    <div class="hero__image">
      <img src="{{ asset('storage/' . $hero->imagen) }}" alt="{{ $hero->nombre }}">
    </div>
  </section>
@empty
  <section class="hero" style="justify-content: center; text-align: center;">
    <h2 style="color: white;">No hay productos disponibles por ahora.</h2>
  </section>
@endforelse

{{-- ── GRID DE PRODUCTOS ── --}}
<section class="section">
  <div style="max-width: 1300px; margin: 0 auto;">
    <h2 class="section__title">NUEVOS <span>LANZAMIENTOS</span></h2>
    <div class="grid">
      @foreach($sneakers->skip(1) as $item)
        @php $tallasItem = $tallasMap[$item->categoria] ?? []; @endphp
        <div class="product-card">
          @auth
            @if(Auth::user()->email === 'benjalpz01@icloud.com')
            <div class="admin-actions">
              <a href="{{ route('sneakers.edit', $item->id) }}" class="btn-edit" title="Editar">Editar</a>
            </div>
            @endif
          @endauth

          <img src="{{ asset('storage/' . $item->imagen) }}" alt="{{ $item->nombre }}" class="product-card__img">

          <p class="product-card__brand">{{ $item->marca }}</p>
          <h3 class="product-card__name">{{ $item->nombre }}</h3>
          <p style="color: #666; font-size: 12px; text-transform: uppercase;">{{ $item->color }}</p>

          <form action="{{ route('cart.add', $item->id) }}" method="POST">
            @csrf
            @if(count($tallasItem))
              <p class="size-label" style="margin-top: 10px;">Talla (MX)</p>
              <div class="card-sizes">
                @foreach($tallasItem as $t)
                  <label>
                    <input type="radio" name="talla" value="{{ $t }}" required>
                    <span class="size-btn-sm">{{ $t }}</span>
                  </label>
                @endforeach
              </div>
            @endif
            <div class="product-card__footer">
              <span class="product-card__price">${{ number_format($item->precio, 2) }}</span>
              <button type="submit" class="btn-cart-sm">+ CARRITO</button>
            </div>
          </form>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endsection