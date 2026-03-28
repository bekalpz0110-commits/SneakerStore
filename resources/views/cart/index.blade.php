@extends('layouts.app')
@section('content')
<style>
  .cart-wrapper {
    max-width: 900px;
    margin: 0 auto;
    padding: 48px 24px;
    animation: fadeUp .5s both;
  }

  .cart-header {
    margin-bottom: 32px;
  }

  .cart-header__tag {
    font-size: .72rem;
    font-weight: 500;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 8px;
  }

  .cart-header__title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    color: #fff;
  }

  .cart-header__title span { color: var(--accent); }

  /* ── Tabla de productos ── */
  .cart-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 32px;
  }

  .cart-table th {
    font-size: .68rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: var(--muted);
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid var(--border);
  }

  .cart-table td {
    padding: 16px;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
  }

  .cart-item__img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--border);
  }

  .cart-item__img-placeholder {
    width: 80px;
    height: 80px;
    background: #222;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    border: 1px solid var(--border);
  }

  .cart-item__name {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    color: #fff;
    margin-bottom: 4px;
  }

  .cart-item__brand {
    font-size: .75rem;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: .08em;
  }

  .cart-item__talla {
    font-size: .8rem;
    color: var(--muted);
    margin-top: 2px;
  }

  .cart-item__cantidad {
    font-size: 1rem;
    color: var(--ink);
    font-weight: 500;
    text-align: center;
  }

  .cart-item__precio {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: #fff;
  }

  .cart-item__subtotal {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: var(--accent);
    font-weight: 600;
  }

  /* ── Botón eliminar ── */
  .btn-remove {
    background: transparent;
    border: 1px solid #c0392b;
    color: #c0392b;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: .78rem;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: background .2s, color .2s;
  }

  .btn-remove:hover {
    background: #c0392b;
    color: #fff;
  }

  /* ── Resumen total ── */
  .cart-summary {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 28px 32px;
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .cart-summary__row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: .92rem;
    color: var(--muted);
  }

  .cart-summary__row.total {
    border-top: 1px solid var(--border);
    padding-top: 16px;
    margin-top: 4px;
  }

  .cart-summary__row.total span:first-child {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    color: #fff;
  }

  .cart-summary__row.total span:last-child {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: var(--accent);
  }

  .btn-checkout {
    width: 100%;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 15px;
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    transition: background .2s, transform .18s;
    letter-spacing: .03em;
  }

  .btn-checkout:hover {
    background: #a8401e;
    transform: translateY(-2px);
  }

  .btn-clear {
    width: 100%;
    background: transparent;
    color: var(--muted);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 11px;
    font-family: 'DM Sans', sans-serif;
    font-size: .88rem;
    cursor: pointer;
    transition: border-color .2s, color .2s;
  }

  .btn-clear:hover {
    border-color: #c0392b;
    color: #c0392b;
  }

  /* ── Empty state ── */
  .cart-empty {
    text-align: center;
    padding: 80px 20px;
    color: var(--muted);
  }

  .cart-empty__icon { font-size: 5rem; margin-bottom: 20px; }

  .cart-empty__title {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: #fff;
    margin-bottom: 12px;
  }

  .cart-empty__link {
    display: inline-block;
    margin-top: 20px;
    background: var(--accent);
    color: #fff;
    padding: 12px 28px;
    border-radius: 8px;
    text-decoration: none;
    font-size: .92rem;
    font-weight: 500;
    transition: background .2s;
  }

  .cart-empty__link:hover { background: #a8401e; }
</style>

<div class="cart-wrapper">

  <div class="cart-header">
    <p class="cart-header__tag">Mi compra</p>
    <h1 class="cart-header__title">Carrito de <span>Compras</span></h1>
  </div>

  @if(count($cart) > 0)

    <table class="cart-table">
      <thead>
        <tr>
          <th>Producto</th>
          <th>Info</th>
          <th style="text-align:center">Cantidad</th>
          <th>Precio</th>
          <th>Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @foreach($cart as $id => $item)
        <tr>
          <td>
            @if($item['imagen'])
              <img src="{{ asset('storage/' . $item['imagen']) }}" alt="{{ $item['nombre'] }}" class="cart-item__img">
            @else
              <div class="cart-item__img-placeholder"></div>
            @endif
          </td>
          <td>
            <p class="cart-item__name">{{ $item['nombre'] }}</p>
            <p class="cart-item__brand">{{ $item['marca'] }}</p>
            <p class="cart-item__talla">Talla: {{ $item['talla'] }}</p>
          </td>
          <td>
            <p class="cart-item__cantidad">{{ $item['cantidad'] }}</p>
          </td>
          <td>
            <span class="cart-item__precio">${{ number_format($item['precio'], 2) }}</span>
          </td>
          <td>
            <span class="cart-item__subtotal">
              ${{ number_format($item['precio'] * $item['cantidad'], 2) }}
            </span>
          </td>
          <td>
            <form action="{{ route('cart.remove', $id) }}" method="POST">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-remove">Quitar</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <div class="cart-summary">
      <div class="cart-summary__row">
        <span>Productos</span>
        <span>{{ collect($cart)->sum('cantidad') }} artículos</span>
      </div>
      <div class="cart-summary__row">
        <span>Envío</span>
        <span>Por calcular</span>
      </div>
      <div class="cart-summary__row total">
        <span>Total</span>
        <span>${{ number_format($total, 2) }}</span>
      </div>

      <button class="btn-checkout">
        Proceder al pago
      </button>

      <form action="{{ route('cart.clear') }}" method="POST"
            onsubmit="return confirm('¿Vaciar el carrito?')">
        @csrf
        <button type="submit" class="btn-clear">Vaciar carrito</button>
      </form>
    </div>

  @else

    <div class="cart-empty">
      <div class="cart-empty__icon"></div>
      <p class="cart-empty__title">Tu carrito está vacío</p>
      <p>Agrega algunos tenis para empezar</p>
      <a href="{{ route('home') }}" class="cart-empty__link">Ver productos</a>
    </div>

  @endif

</div>

@endsection