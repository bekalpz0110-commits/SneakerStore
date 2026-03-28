@extends('layouts.app')
@section('content')
<style>
  .search-header {
    padding: 48px 40px 32px;
    animation: fadeUp .5s both;
  }

  .search-header__tag {
    font-size: .72rem;
    font-weight: 500;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 8px;
  }

  .search-header__title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    color: #fff;
    margin-bottom: 24px;
  }

  .search-header__title span { color: var(--accent); }

  /* ── Buscador grande ── */
  .search-bar {
    display: flex;
    align-items: center;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 12px 20px;
    gap: 12px;
    max-width: 560px;
    margin-bottom: 12px;
  }

  .search-bar input {
    background: transparent;
    border: none;
    outline: none;
    color: var(--ink);
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    width: 100%;
  }

  .search-bar input::placeholder { color: var(--muted); }

  .search-bar button {
    background: var(--accent);
    border: none;
    color: #fff;
    padding: 8px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-size: .9rem;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    transition: background .2s;
    white-space: nowrap;
  }

  .search-bar button:hover { background: #a8401e; }

  .search-count {
    font-size: .85rem;
    color: var(--muted);
    margin-bottom: 0;
  }

  .search-count span { color: var(--accent); font-weight: 500; }

  /* ── Grid ── */
  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px;
    padding: 0 40px 64px;
  }

  .product-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
    transition: transform .25s, box-shadow .25s;
    animation: fadeUp .5s both;
  }

  .product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(0,0,0,.4);
  }

  .product-card__img {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }

  .product-card__img-placeholder {
    width: 100%;
    height: 200px;
    background: #222;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
  }

  .product-card__body { padding: 18px; }

  .product-card__brand {
    font-size: .7rem;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: .1em;
    font-weight: 500;
    margin-bottom: 4px;
  }

  .product-card__name {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: #fff;
    margin-bottom: 6px;
  }

  .product-card__meta {
    font-size: .8rem;
    color: var(--muted);
    margin-bottom: 12px;
  }

  .product-card__footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-top: 1px solid var(--border);
    padding-top: 12px;
    gap: 8px;
    flex-wrap: wrap;
  }

  .product-card__price {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    color: #fff;
  }

  .btn-cart {
    background: var(--accent);
    color: #fff;
    border: none;
    padding: 7px 16px;
    border-radius: 6px;
    font-size: .8rem;
    font-weight: 500;
    cursor: pointer;
    transition: background .2s;
    font-family: 'DM Sans', sans-serif;
  }

  .btn-cart:hover { background: #a8401e; }

  .btn-edit-sm {
    color: var(--muted);
    text-decoration: none;
    font-size: .75rem;
    transition: color .2s;
  }

  .btn-edit-sm:hover { color: var(--accent2); }

  /* ── Empty state ── */
  .empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 20px;
    color: var(--muted);
  }

  .empty__icon { font-size: 4rem; margin-bottom: 16px; }

  .empty__text {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    color: #fff;
    margin-bottom: 8px;
  }
</style>

<div class="search-header">
  <p class="search-header__tag">Resultados de búsqueda</p>
  <h1 class="search-header__title">
    Buscando: <span>"{{ $query }}"</span>
  </h1>

  <form action="{{ route('sneakers.search') }}" method="GET" class="search-bar">
    <input type="text" name="q"
           placeholder="Buscar tenis…"
           value="{{ $query }}">
    <button type="submit">🔍 Buscar</button>
  </form>

  <p class="search-count">
    <span>{{ $sneakers->count() }}</span>
    {{ $sneakers->count() == 1 ? 'resultado encontrado' : 'resultados encontrados' }}
  </p>
</div>

<div class="grid">
  @forelse($sneakers as $sneaker)
  <div class="product-card">
    @if($sneaker->imagen)
      <img src="{{ $sneaker->imagen }}" alt="{{ $sneaker->nombre }}" class="product-card__img">
    @else
      <div class="product-card__img-placeholder">👟</div>
    @endif

    <div class="product-card__body">
      <p class="product-card__brand">{{ $s