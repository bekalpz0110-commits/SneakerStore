@extends('layouts.app')

@section('content')

<div class="main-container" style="background-color: #000; min-height: 100vh; padding: 40px 20px;">
    <div class="form-card" style="max-width: 600px; margin: 0 auto; background-color: #121212; border: 1px solid #333; border-radius: 8px; overflow: hidden; font-family: 'Arial', sans-serif; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">

        <div style="padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333;">
            <h2 style="color: #fff; margin: 0; font-size: 24px;">Agregar <span style="color: #d84315;">Tenis</span></h2>
            <a href="{{ route('home') }}" style="color: #999; text-decoration: none; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">← Volver</a>
        </div>

        {{-- Errores de validación --}}
        @if($errors->any())
            <div style="margin: 20px 30px 0; background: #2a0a0a; border: 1px solid #d84315; border-radius: 6px; padding: 12px 16px;">
                @foreach($errors->all() as $error)
                    <p style="color: #ff6b6b; font-size: 12px; margin: 4px 0;">⚠ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('sneakers.store') }}" enctype="multipart/form-data" style="padding: 30px;">
            @csrf

            {{-- Talla oculta — se llena automáticamente con JS según la categoría --}}
            <input type="hidden" id="talla" name="talla" value="">

            <div class="form-card__body">
                {{-- Nombre --}}
                <div class="field" style="margin-bottom: 20px;">
                    <label for="nombre" style="color: #888; display: block; margin-bottom: 8px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Nombre del modelo</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Jordan 4 'Black Cat'" value="{{ old('nombre') }}" required style="width: 100%; background: #1a1a1a; border: 1px solid #333; color: #fff; padding: 12px; border-radius: 4px; outline: none;">
                </div>

                {{-- Marca y Categoría --}}
                <div class="row-2" style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <div class="field" style="flex: 1;">
                        <label for="marca" style="color: #888; display: block; margin-bottom: 8px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Marca</label>
                        <input type="text" id="marca" name="marca" placeholder="Nike" value="{{ old('marca') }}" required style="width: 100%; background: #1a1a1a; border: 1px solid #333; color: #fff; padding: 12px; border-radius: 4px; outline: none;">
                    </div>
                    <div class="field" style="flex: 1;">
                        <label for="categoria" style="color: #888; display: block; margin-bottom: 8px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Sección / Categoría</label>
                        <select id="categoria" name="categoria" required onchange="asignarTallas(this.value)" style="width: 100%; background: #1a1a1a; border: 1px solid #333; color: #fff; padding: 12px; border-radius: 4px; outline: none; cursor: pointer;">
                            <option value="" disabled selected>-- Selecciona --</option>
                            <option value="Hombres" {{ old('categoria') == 'Hombres' ? 'selected' : '' }}>Hombres</option>
                            <option value="Mujeres" {{ old('categoria') == 'Mujeres' ? 'selected' : '' }}>Mujeres</option>
                            <option value="Niños"   {{ old('categoria') == 'Niños'   ? 'selected' : '' }}>Niños</option>
                        </select>
                        <p id="tallas-preview" style="color: #d84315; font-size: 10px; margin-top: 6px; min-height: 14px;"></p>
                    </div>
                </div>

                {{-- Precio --}}
                <div class="field" style="margin-bottom: 20px;">
                    <label for="precio" style="color: #888; display: block; margin-bottom: 8px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Precio ($)</label>
                    <input type="number" step="0.01" id="precio" name="precio" placeholder="2499.00" value="{{ old('precio') }}" required style="width: 100%; background: #1a1a1a; border: 1px solid #333; color: #fff; padding: 12px; border-radius: 4px; outline: none;">
                </div>

                {{-- Imagen --}}
                <div class="field" style="margin-bottom: 20px;">
                    <label for="imagen" style="color: #888; display: block; margin-bottom: 8px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Imagen del Producto</label>
                    <div style="background: #1a1a1a; border: 1px solid #333; border-radius: 4px; padding: 10px;">
                        <input type="file" id="imagen" name="imagen" accept="image/*" required onchange="previewImage(event)" style="color: #888; font-size: 12px; width: 100%;">
                    </div>
                    <div id="preview-container" style="margin-top: 15px; display: none; text-align: center;">
                        <img id="preview-img" src="#" alt="Vista previa" style="max-width: 180px; border-radius: 6px; border: 1px solid #d84315; padding: 5px; background: #000;">
                    </div>
                </div>

                {{-- Descripción --}}
                <div class="field" style="margin-bottom: 30px;">
                    <label for="descripcion" style="color: #888; display: block; margin-bottom: 8px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">Descripción del Producto</label>
                    <textarea id="descripcion" name="descripcion" rows="3" placeholder="Detalles adicionales del par..." style="width: 100%; background: #1a1a1a; border: 1px solid #333; color: #fff; padding: 12px; border-radius: 4px; resize: none; outline: none;">{{ old('descripcion') }}</textarea>
                </div>

                {{-- Botón Enviar --}}
                <button type="submit" style="width: 100%; background-color: #d84315; color: #fff; border: none; padding: 16px; border-radius: 6px; font-weight: bold; font-size: 14px; cursor: pointer; text-transform: uppercase; letter-spacing: 1px;">
                    Agregar Tenis a la Tienda
                </button>
            </div>
        </form>
    </div>
</div>

<script>
  const tallasMap = {
    'Hombres': ['25', '25.5', '26', '26.5', '27', '27.5', '28', '28.5', '29', '29.5', '30'],
    'Mujeres': ['22', '22.5', '23', '23.5', '24', '24.5', '25', '25.5', '26', '26.5'],
    'Niños':   ['14', '15', '16', '17', '18', '19', '20', '21', '22', '23'],
  };

  function asignarTallas(categoria) {
    const tallas = tallasMap[categoria] ?? [];
    document.getElementById('talla').value = tallas.join(',');
    document.getElementById('tallas-preview').textContent = tallas.length
      ? '✓ Tallas: ' + tallas.join(' · ')
      : '';
  }

  const categoriaActual = document.getElementById('categoria').value;
  if (categoriaActual) asignarTallas(categoriaActual);

  function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
      document.getElementById('preview-img').src = reader.result;
      document.getElementById('preview-container').style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
  }
</script>

@endsection