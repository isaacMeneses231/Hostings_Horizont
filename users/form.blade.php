{{-- ASUNCIÓN: La variable pasada al parcial es $user (singular) --}}

<h6 class="heading-small text-muted mb-4">Datos del Usuario</h6>
<div class="pl-lg-4 card-body-form">
    <div class="row container-table">
        
        {{-- Campo: name --}}
        <div class="form-group">
            <label class="form-control-label" for="name"><i class="fas fa-user-circle"></i> Nombre Completo</label>
            <input type="text"
                   class="form-control form-control-alternative input-form"
                   id="name"
                   name="name"
                   placeholder="Agregar nombre completo"
                   value="{{ old('name', $user->name ?? '') }}"
                   required>
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        {{-- Campo: email --}}
        <div class="form-group">
            <label class="form-control-label" for="email"><i class="fas fa-envelope-square"></i> Correo Electrónico (Email)</label>
            <input type="email"
                   class="form-control form-control-alternative input-form"
                   id="email"
                   name="email"
                   placeholder="Agregar un correo electrónico"
                   value="{{ old('email', $user->email ?? '') }}"
                   required>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

    </div>
</div>

<hr class="my-4" />
<h6 class="heading-small text-muted mb-4">Cambio de Contraseña (Dejar en blanco para no cambiar)</h6>
<div class="pl-lg-4 card-body-form">
    <div class="row container-table">

        {{-- Campo: password --}}
        <div class="form-group">
            <label class="form-control-label" for="password"><i class="fas fa-key"></i> Contraseña</label>
            <input type="password"
                   class="form-control form-control-alternative input-form"
                   id="password"
                   name="password"
                   {{ isset($user) ? '' : 'required' }}> {{-- Requerido solo en Creación --}}
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            @if (isset($user))
                <small class="form-text text-muted">Deja en blanco si no deseas cambiar la contraseña.</small>
            @endif
        </div>
        
        {{-- Campo: passwordConfirmation (¡Usando camelCase!) --}}
        <div class="form-group">
            <label class="form-control-label" for="passwordConfirmation"><i class="fas fa-key"></i> Confirmar Contraseña</label>
            <input type="password"
                   class="form-control form-control-alternative input-form"
                   id="passwordConfirmation"
                   name="passwordConfirmation"
                   {{ isset($user) ? '' : 'required' }}>
        </div>

    </div>
</div>

<hr class="my-4" />
<h6 class="heading-small text-muted mb-4">Imagen de Perfil</h6>
<div class="pl-lg-4 card-body-form">
    
    {{-- Muestra la imagen actual --}}
    @if (isset($user) && $user->profileImage)
        <div class="mb-3">
            <label class="form-control-label">Imagen actual</label>
            <img src="{{ $user->image() }}" alt="Imagen actual" style="max-width: 150px; border-radius: 50%;">
        </div>
    @endif

    {{-- Campo: profileImage (Subida de archivo) --}}
    <div class="form-group">
        <label class="form-control-label" for="profileImage"><i class="fas fa-image"></i> Subir nueva Imagen de Perfil</label>
        <input type="file"
               class="form-control form-control-alternative input-form"
               id="profileImage"
               name="profileImage"
               accept="image/*">
        @error('profileImage')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

</div>

<div class="form-group button-student asis">
    <button type="submit" class="btn btn-primary btn-secundary" style="width: 30%">
        <i class="fas fa-save"></i> Guardar
    </button>
</div>