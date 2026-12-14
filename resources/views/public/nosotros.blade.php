@extends('layouts.public')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4"><i class="fas fa-info-circle" style="color: #1a237e;"></i> Nosotros</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="p-4" style="background: white; border-radius: 10px; border: 2px solid #1a237e;">
                <h3>¿Quiénes somos?</h3>
                <p>Tienda Vida es una empresa boliviana dedicada a la comercialización de electrodomésticos de alta calidad. Fundada en 2018 en la ciudad de El Alto, nos hemos posicionado como una tienda confiable para familias de ingresos medios.</p>
                <p>Ofrecemos productos de marcas reconocidas como Samsung, LG, Sony, Xiaomi, entre otras, siempre con los mejores precios del mercado.</p>
                <h4 class="mt-3">Nuestra Misión</h4>
                <p>Brindar a nuestros clientes electrodomésticos de calidad con precios accesibles, garantizando una experiencia de compra satisfactoria.</p>
                <h4>Nuestra Visión</h4>
                <p>Ser la tienda de electrodomésticos líder en El Alto y expandirnos a nivel nacional.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4" style="background: white; border-radius: 10px; border: 2px solid #1a237e;">
                <h3><i class="fas fa-check-circle" style="color: #2e7d32;"></i> Valores</h3>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Calidad en cada producto</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Atención personalizada</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Precios competitivos</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Compromiso con el cliente</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Innovación constante</li>
                </ul>
                <h4 class="mt-3"><i class="fas fa-users" style="color: #1a237e;"></i> Nuestro Equipo</h4>
                <p>Contamos con un equipo de profesionales capacitados para brindarte la mejor asesoría en la compra de tus electrodomésticos.</p>
            </div>
        </div>
    </div>
</div>
@endsection