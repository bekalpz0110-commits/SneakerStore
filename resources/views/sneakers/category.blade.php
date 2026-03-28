@extends('layouts.app')
@section('content')

<style>
  .category-header { padding: 48px 40px 0; animation: fadeUp .5s both; }
  .category-header__tag { font-size: .72rem; font-weight: 500; letter-spacing: .14em; text-transform: uppercase; color: var(--accent); margin-bottom: 8px; }
  .category-header__title { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 4vw, 3rem); color: #fff; margin-bottom: 24px; }
  .category-header__title span { color: var(--accent); }
  .category-search { display: flex; align-items: center; background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 10px 18px; gap: 10px; max-width: 400px; margin-bottom: 40px; }
  .category-search input { background: transparent; border: none; outline: none; color: #fff; font-family: 'DM Sans', sans-serif; font-size: .92rem; width: 100%; }
  .category-search button { background: var(--accent); border: none; color: #fff; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: .85rem; font-weight: 500; }
  .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; padding: 0 40px 64px; }
  .product-card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; transition: transform .25s; }
  .product-card__img { width: 100%; height: 200px; object-fit: cover; }
  .product-card__body { padding: 18px; }
  .card-sizes { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
  .card-sizes input[type="radio"] { display: none; }
  .card-sizes .size-btn-sm { display: inline-block; padding: 5px 10px; border: 1px solid #444; border-radius: 5px; color: #aaa; font-size: 11px; cursor: pointer; }
  .card-sizes input[type="radio"]:checked + .size-btn-sm { border-color: var(--accent); color: #fff; background: var(--accent); }
  .product-card__footer { display: flex; align-items: center; justify-content: space-between; border-top: 1px solid var(--border); padding-top: 12px; }
  .btn-cart { background: var(--accent); color: #fff; border: none; padding: 7px 16px; border-radius: 6px; cursor: pointer; }
  .empty { grid-column: 1 / -1; text-align: center; padding: 80px 20px; color: #888; }
</style>

@php
$tallasMap = [
    'Hombres' => ['25', '25.5', '26', '26.5', '27', '27.5', '28', '28.5', '29', '29.5', '30'],
    'Mujeres' => ['22', '22.5', '23', '23.5', '24', '24.5', '25', '25.5', '26', '26.5'],
    'Niños'   => ['14', '15', '16', '17', '18', '19', '20', '21', '22', '23'],
];
@endphp

<div class="category-header">
    <p class="category-header__tag">Colección</p>
    <h1 class="category-header__title">
        {{ $categoria == 'Ninos' ? 'Niños' : ucfirst($categoria) }}
        <span>— Tenis</span>
    </h1>

    <form action="{{ route('sneakers.search') }}" method="GET" class="category-search">
        <input type="hidden" name="categoria" value="{{ $categoria }}">
        <input type="text" name="q" placeholder="Buscar en {{ $categoria }}…" value="{{ request('q') }}">
        <button type="submit">Buscar</button>
    </form>
</div>

<div class="grid">
    @forelse($sneakers as $sneaker)
        @php $tallas = $tallasMap[$sneaker->categoria] ?? []; @endphp
        <div class="product-card">
            @if($sneaker->imagen)
                <img src="{{ asset('storage/' . $sneaker->imagen) }}" alt="{{ $sneaker->nombre }}" class="product-card__img">
            @else
                <div class="product-card__img-placeholder" style="width:100%; height:200px; background:#222; display:flex; align-items:center; justify-content:center; font-size:3rem;">👟</div>
            @endif

            <div class="product-card__body">
                <p style="font-size: .7rem; color: var(--accent); text-transform: uppercase; margin-bottom: 4px;">{{ $sneaker->marca }}</p>
                <p style="font-family: 'Playfair Display', serif; font-size: 1.1rem; color: #fff; margin-bottom: 6px;">{{ $sneaker->nombre }}</p>
                <p style="font-size: .8rem; color: #888; margin-bottom: 10px;">{{ $sneaker->color }}</p>

                <form action="{{ route('cart.add', $sneaker->id) }}" method="POST">
                    @csrf
                    @if(count($tallas))
                        <p style="font-size: .7rem; color: #888; text-transform: uppercase; margin-bottom: 8px;">Talla (MX)</p>
                        <div class="card-sizes">
                            @foreach($tallas as $t)
                                <label>
                                    <input type="radio" name="talla" value="{{ $t }}" required>
                                    <span class="size-btn-sm">{{ $t }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <div class="product-card__footer">
                        <span style="font-family: 'Playfair Display', serif; font-size: 1.2rem; color: #fff;">
                            ${{ number_format($sneaker->precio, 2) }}
                        </span>
                        <button type="submit" class="btn-cart">+ Carrito</button>
                        
                        @auth
                            @if(Auth::user()->role === 'admin' || Auth::user()->email === 'benjalpz01@icloud.com')
                                <a href="{{ route('sneakers.edit', $sneaker->id) }}" style="color: #888; text-decoration: none; font-size: .75rem;">Editar</a>
                            @endif
                        @endauth
                    </div>
                </form>
            </div>
        </div>
    @empty
        <div class="empty">
            <div style="font-size: 4rem; margin-bottom: 16px;">👟</div>
            <p style="font-family: 'Playfair Display', serif; font-size: 1.4rem; color: #fff; margin-bottom: 8px;">No hay tenis en esta categoría</p>
            <p>Agrega el primero desde <a href="{{ route('sneakers.create') }}" style="color:var(--accent)">aquí</a></p>
        </div>
    @endforelse
</div>

@endsection