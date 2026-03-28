@extends('layouts.app')
@section('content')
<style>
  body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 48px 16px;
  }

  .form-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,.3);
    width: 100%;
    max-width: 560px;
    animation: fadeUp .45s both;
  }

  .form-card__header {
    background: #0a0a0a;
    padding: 20px 28px;
    border-left: 3px solid var(--accent2);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .form-card__header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    color: #fff;
    margin: 0;
  }

  .form-card__header h2 span { color: var(--accent2); }

  .back-link {
    font-size: .78rem;
    color: rgba(255,255,255,.5);
    text-decoration: none;
    letter-spacing: .06em;
    text-transform: uppercase;
    font-weight: 500;
    transition: color .2s;
  }

  .back-link:hover { color: var(--accent2); }

  .form-card__body {
    padding: 28px 28px 8px;
    display: flex;
    flex-direction: column;
    gap: 18px;
  }

  .row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }

  .field {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .field label {
    font-size: .68rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: var(--muted);
  }

  .field input,
  .field select,
  .field textarea {
    background: #111;
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 11px 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: .92rem;
    color: var(--ink);
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    width: 100%;
  }

  .field input::placeholder,
  .field textarea::placeholder { color: var(--muted); }

  .field input:focus,
  .field select:focus,
  .field textarea:focus {
    border-color: var(--accent2);
    box-shadow: 0 0 0 3px rgba(61,107,143,.12);
  }

  .field textarea {
    resize: vertical;
    min-height: 90px;
  }

  .field select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23888' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 36px;
    cursor: pointer;
  }

  .field select option { background: #1c1c1c; }

  /* Input de archivo */
  .field input[type="file"] {
    padding: 8px 14px;
    cursor: pointer;
    color: var(--muted);
  }

  .field input[type="file"]::-webkit-file-upload-button {
    background: var(--accent2);
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 6px 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: .85rem;
    cursor: pointer;
    margin-right: 10px;
    transition: background .2s;
  }

  .field input[type="file"]::-webkit-file-upload-button:hover {
    background: #2e5270;
  }

  /* Imagen actual */
  .img-label {
    font-size: .68rem;
    color: var(--muted);
    margin-bottom: 4px;
  }

  .img-preview {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--border);
    margin-top: 4px;
  }

  .img-hint {
    font-size: .72rem;
    color: var(--muted);
    margin-top: 4px;
  }

  .form-divider {
    height: 1px;
    background: var(--border);
    margin: 8px 0 0;
  }

  .form-card__footer {
    padding: 20px 28px 28px;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .btn-update {
    width: 100%;
    background: var(--accent2);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: .95rem;
    font-weight: 500;
    letter-spacing: .03em;
    cursor: pointer;
    transition: background .2s, transform .18s, box-shadow .18s;
  }

  .btn-update:hover {
    background: #2e5270;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(61,107,143,.25);
  }

  .btn-delete {
    width: 100%;
    background: transparent;
    color: #c0392b;
    border: 1px solid #c0392b;
    border-radius: 8px;
    padding: 11px;
    font-family: 'DM Sans', sans-serif;
    font-size: .88rem;
    font-weight: 500;
    cursor: pointer;
    transition: background .2s, color .2s;
  }

  .btn-delete:hover {
    background: #c0392b;
    color: #fff;
  }
</style>

<div class="form-card">

  <div class="form-card__header">
    <h2>Editar <span>Tenis</span></h2>
    <a href="{{ route('home') }}" class="back-link">← Volver</a>
  </div>

  {{-- enctype="multipart/form-data" obligatorio para subir archivos --}}
  <form method="POST" action="{{ route('sneakers.update', $sneaker->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-card__body">

      {{-- Nombre --}}
      <div class="field">
        <label for="nombre">Nombre del modelo</label>
        <input type="text" id="nombre" name="nombre"
               placeholder="Ej. Air Max 90"
               value="{{ old('nombre', $sneaker->nombre) }}">
      </div>

      {{-- Marca + Categoría --}}
      <div class="row-2">
        <div class="field">
          <label for="marca">Marca</label>
          <input type="text" id="marca" name="marca"
                 placeholder="Ej. Nike"
                 value="{{ old('marca', $sneaker->marca) }}">
        </div>
        <div class="field">
          <label for="categoria">Categoría</label>
          <select id="categoria" name="categoria">
            <option value="hombres" {{ old('categoria', $sneaker->categoria) == 'hombres' ? 'selected' : '' }}>Hombres</option>
            <option value="mujeres" {{ old('categoria', $sneaker->categoria) == 'mujeres' ? 'selected' : '' }}>Mujeres</option>
            <option value="ninos"   {{ old('categoria', $sneaker->categoria) == 'ninos'   ? 'selected' : '' }}>Niños</option>
          </select>
        </div>
      </div>

      {{-- Precio + Stock --}}
      <div class="row-2">
        <div class="field">
          <label for="precio">Precio ($)</label>
          <input type="number" id="precio" name="precio"
                 placeholder="Ej. 2499.00" step="0.01"
                 value="{{ old('precio', $sneaker->precio) }}">
        </div>
        <div class="field">
          <label for="stock">Stock</label>
          <input type="number" id="stock" name="stock"
                 placeholder="Ej. 10"
                 value="{{ old('stock', $sneaker->stock) }}">
        </div>
      </div>

      {{-- Talla + Color --}}
      <div class="row-2">
        <div class="field">
          <label for="talla">Talla</label>
          <input type="text" id="talla" name="talla"
                 placeholder="Ej. 27"
                 value="{{ old('talla', $sneaker->talla) }}">
        </div>
        <div class="field">
          <label for="color">Color</label>
          <input type="text" id="color" name="color"
                 placeholder="Ej. Negro/Blanco"
                 value="{{ old('color', $sneaker->color) }}">
        </div>
      </div>

      {{-- Imagen --}}
      <div class="field">
        <label for="imagen">Imagen del tenis</label>

        {{-- Muestra la imagen actual --}}
        @if($sneaker->imagen)
          <img id="img-preview"
               src="{{ asset('storage/' . $sneaker->imagen) }}"
               alt="Imagen actual" class="img-preview">
        @else
          <img id="img-preview" src="" alt="Preview"
               class="img-preview" style="display:none">
        @endif

        <input type="file" id="imagen" name="imagen" accept="image/*">
        <span class="img-hint">Deja vacío para mantener la imagen actual</span>
      </div>

      {{-- Descripción --}}
      <div class="field">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion"
                  placeholder="Describe el modelo…">{{ old('descripcion', $sneaker->descripcion) }}</textarea>
      </div>

    </div>

    <div class="form-divider"></div>

    <div class="form-card__footer">
      <button type="submit" class="btn-update">💾 Guardar Cambios</button>
    </div>

  </form>

  {{-- Eliminar --}}
  <form action="{{ route('sneakers.destroy', $sneaker->id) }}"
        method="POST"
        style="padding: 0 28px 28px;"
        onsubmit="return confirm('¿Eliminar este tenis?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-delete">🗑️ Eliminar Tenis</button>
  </form>

</div>

{{-- Preview en tiempo real al seleccionar nueva imagen --}}
<script>
  document.getElementById('imagen').addEventListener('change', function () {
    const file = this.files[0];
    const preview = document.getElementById('img-preview');

    if (file) {
      const reader = new FileReader();
      reader.onload = e => {
        preview.src = e.target.result;
        preview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    }
  });
</script>

@endsection