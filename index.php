<?php
$theme_uri = function_exists('get_template_directory_uri') ? get_template_directory_uri() : '.';
$logo_url  = $theme_uri . '/assets/img/logo-la-march.jpg';
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>La March | Los Mejores de la H</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            display: ['"Bebas Neue"', 'sans-serif'],
            sans: ['Montserrat', 'sans-serif'],
          },
          colors: {
            marchOrange: '#F57C00',
            marchAmber: '#FFA000',
            marchYellow: '#FFD600',
            marchDark: '#121212',
            marchCard: '#1E1E1E',
          }
        }
      }
    }
  </script>
  <style>
    html { scroll-behavior: smooth; }
    .hero-bg {
      background: linear-gradient(135deg, rgba(18,18,18,0.92) 0%, rgba(245,124,0,0.78) 100%),
                  url('https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    }
    .glass-card {
      background: rgba(30, 30, 30, 0.88);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 214, 0, 0.18);
    }
    .tab-active {
      background-color: #FFD600;
      color: #121212;
      font-weight: 800;
    }
  </style>
  <?php if (function_exists('wp_head')) { wp_head(); } ?>
</head>
<body class="bg-marchDark text-white font-sans antialiased">

  <!-- NAVBAR -->
  <header class="sticky top-0 z-50 bg-marchDark/95 backdrop-blur-md border-b border-marchYellow/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      <a href="#inicio" class="flex items-center gap-3 group">
        <img src="<?php echo esc_url($logo_url); ?>" alt="Logotipo La March - Los mejores de la H" class="w-14 h-14 rounded-full object-cover border-2 border-marchYellow shadow-lg group-hover:scale-105 transition-transform" />
        <div>
          <span class="font-display text-3xl tracking-wider text-marchYellow block leading-none">LA MARCH</span>
          <span class="text-xs font-bold uppercase tracking-widest text-marchOrange">Los mejores de la H</span>
        </div>
      </a>

      <nav class="hidden md:flex items-center gap-8 text-sm font-bold uppercase tracking-wider">
        <a href="#inicio" class="hover:text-marchYellow transition-colors">Inicio</a>
        <a href="#nosotros" class="hover:text-marchYellow transition-colors">Nosotros</a>
        <a href="#menu" class="hover:text-marchYellow transition-colors">Menú</a>
        <a href="#contacto" class="hover:text-marchYellow transition-colors">Ubicación y Contacto</a>
      </nav>

      <div class="flex items-center gap-3">
        <button onclick="toggleCart()" class="relative bg-marchYellow hover:bg-amber-400 text-marchDark font-extrabold px-4 py-2.5 rounded-full text-sm flex items-center gap-2 shadow-lg transition-transform active:scale-95">
          <span>🛒 Tu Pedido</span>
          <span id="cart-count" class="bg-marchDark text-marchYellow text-xs font-black px-2 py-0.5 rounded-full">0</span>
        </button>
      </div>
    </div>
  </header>

  <!-- HERO SECTION -->
  <section id="inicio" class="hero-bg py-20 lg:py-28 border-b border-marchYellow/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-12 items-center">
      <div class="lg:col-span-7 space-y-6">
        <div class="inline-flex items-center gap-2 bg-marchDark/80 border border-marchYellow/40 px-4 py-1.5 rounded-full text-marchYellow text-xs font-extrabold uppercase tracking-widest">
          <span>🔥 Auténtico Sabor de Hermosillo, Sonora</span>
        </div>
        <h1 class="font-display text-6xl sm:text-7xl lg:text-8xl leading-none tracking-tight text-white">
          LA MARCH <br/>
          <span class="text-marchYellow">LOS MEJORES DE LA H</span>
        </h1>
        <p class="text-lg sm:text-xl text-gray-200 max-w-2xl leading-relaxed">
          Burros percherones bien reportados, hamburguesas jugosas, boneless bañados en nuestras salsas de la casa y bebidas bien frías. ¡Pide directo a nuestro WhatsApp y disfruta el verdadero sabor hermosillense!
        </p>
        <div class="flex flex-wrap gap-4 pt-2">
          <a href="#menu" class="bg-marchYellow hover:bg-amber-400 text-marchDark font-black uppercase tracking-wider px-8 py-4 rounded-xl text-base shadow-xl transition-transform hover:-translate-y-0.5">
            Ver Menú Completo
          </a>
          <a href="https://wa.me/526623530254?text=Hola%20La%20March,%20quiero%20hacer%20un%20pedido" target="_blank" rel="noopener" class="bg-green-600 hover:bg-green-500 text-white font-extrabold uppercase tracking-wider px-8 py-4 rounded-xl text-base shadow-xl flex items-center gap-2 transition-transform hover:-translate-y-0.5">
            <span>Pedir por WhatsApp</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-5 flex flex-col items-center">
        <div class="relative p-3 rounded-3xl bg-gradient-to-br from-marchYellow via-marchOrange to-amber-700 shadow-2xl">
          <img src="<?php echo esc_url($logo_url); ?>" alt="Logotipo Oficial La March" class="w-72 h-72 sm:w-80 sm:h-80 rounded-2xl object-cover shadow-inner" />
          <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 bg-marchDark border-2 border-marchYellow px-6 py-2 rounded-full whitespace-nowrap shadow-xl">
            <span class="font-display text-xl tracking-wider text-marchYellow">★ CALIDAD Y SAZÓN 100% DE LA H ★</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MISION, VISION E IDENTIDAD -->
  <section id="nosotros" class="py-20 bg-neutral-950 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="text-marchOrange font-extrabold uppercase tracking-widest text-sm">Nuestra Esencia</span>
        <h2 class="font-display text-5xl sm:text-6xl text-marchYellow mt-1">MISIÓN, VISIÓN E IDENTIDAD</h2>
        <p class="text-gray-400 mt-3">Pasión por la comida urbana de Hermosillo, porciones generosas y el trato cercano que nos distingue.</p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <!-- Misión -->
        <div class="glass-card rounded-2xl p-8 hover:border-marchYellow/60 transition-colors">
          <div class="w-14 h-14 rounded-xl bg-marchOrange/20 border border-marchOrange flex items-center justify-center text-3xl mb-6">🎯</div>
          <h3 class="font-display text-3xl text-marchYellow tracking-wide mb-3">MISIÓN</h3>
          <p class="text-gray-300 leading-relaxed text-sm sm:text-base">
            Ofrecer a nuestros clientes en Hermosillo los mejores burros percherones, hamburguesas y snacks con ingredientes frescos, porciones generosas y un sazón inigualable, brindando siempre un servicio rápido, amable y accesible que supere cada antojo.
          </p>
        </div>

        <!-- Visión -->
        <div class="glass-card rounded-2xl p-8 hover:border-marchYellow/60 transition-colors">
          <div class="w-14 h-14 rounded-xl bg-marchYellow/20 border border-marchYellow flex items-center justify-center text-3xl mb-6">🚀</div>
          <h3 class="font-display text-3xl text-marchYellow tracking-wide mb-3">VISIÓN</h3>
          <p class="text-gray-300 leading-relaxed text-sm sm:text-base">
            Consolidarnos como el punto de referencia gastronómico favorito de "La H", siendo reconocidos por la calidad constante de nuestros platillos, nuestra innovación en combinaciones únicas y el orgullo de representar el auténtico sabor sonorense.
          </p>
        </div>

        <!-- Identidad -->
        <div class="glass-card rounded-2xl p-8 hover:border-marchYellow/60 transition-colors">
          <div class="w-14 h-14 rounded-xl bg-amber-500/20 border border-amber-500 flex items-center justify-center text-3xl mb-6">🔥</div>
          <h3 class="font-display text-3xl text-marchYellow tracking-wide mb-3">IDENTIDAD</h3>
          <p class="text-gray-300 leading-relaxed text-sm sm:text-base">
            Somos una marca alegre, auténtica y orgullosamente hermosillense. Combinamos la tradición del percherón sonorense con toques atrevidos y modernos —como nuestra costra de queso, chiles tatemados y salsas especiales— en un ambiente cercano y lleno de sabor.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- GALERIA REALISTA DE PLATILLOS -->
  <section class="py-12 bg-marchDark border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="relative rounded-2xl overflow-hidden h-64 group">
          <img src="https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=900&q=80" alt="Burros Percherones La March" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent flex items-end p-6">
            <div>
              <span class="text-xs font-extrabold uppercase tracking-wider text-marchYellow">Especialidad de la Casa</span>
              <h3 class="font-display text-3xl text-white">PERCHERONES CLÁSICOS Y ESPECIALES</h3>
            </div>
          </div>
        </div>
        <div class="relative rounded-2xl overflow-hidden h-64 group">
          <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=900&q=80" alt="Hamburguesas La March" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent flex items-end p-6">
            <div>
              <span class="text-xs font-extrabold uppercase tracking-wider text-marchYellow">Al Carbón y Crujientes</span>
              <h3 class="font-display text-3xl text-white">HAMBURGUESAS Y PAPAS CON CARNE</h3>
            </div>
          </div>
        </div>
        <div class="relative rounded-2xl overflow-hidden h-64 group">
          <img src="https://images.unsplash.com/photo-1567620832903-9fc6debc209f?auto=format&fit=crop&w=900&q=80" alt="Boneless La March" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent flex items-end p-6">
            <div>
              <span class="text-xs font-extrabold uppercase tracking-wider text-marchYellow">BBQ • Spicy BBQ • Buffalo • Mango Habanero</span>
              <h3 class="font-display text-3xl text-white">BONELESS Y MALTEADAS</h3>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MENU INTERACTIVO -->
  <section id="menu" class="py-20 bg-marchDark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-12">
        <span class="text-marchOrange font-extrabold uppercase tracking-widest text-sm">Arma tu Orden</span>
        <h2 class="font-display text-5xl sm:text-6xl text-marchYellow mt-1">NUESTRO MENÚ</h2>
        <p class="text-gray-400 mt-2">Selecciona tus platillos favoritos, agrégalos al carrito y envía tu orden lista directo a nuestro WhatsApp.</p>
      </div>

      <!-- Category Tabs -->
      <div class="flex flex-wrap justify-center gap-3 mb-12">
        <button onclick="filterMenu('all')" data-cat="all" class="menu-tab tab-active px-5 py-2.5 rounded-full text-sm uppercase tracking-wider border border-marchYellow/40 transition-all">Todo el Menú</button>
        <button onclick="filterMenu('clasicos')" data-cat="clasicos" class="menu-tab bg-marchCard hover:bg-neutral-800 text-white px-5 py-2.5 rounded-full text-sm font-bold uppercase tracking-wider border border-white/10 transition-all">Percherones Clásicos</button>
        <button onclick="filterMenu('especiales')" data-cat="especiales" class="menu-tab bg-marchCard hover:bg-neutral-800 text-white px-5 py-2.5 rounded-full text-sm font-bold uppercase tracking-wider border border-white/10 transition-all">Percherones Especiales</button>
        <button onclick="filterMenu('hamburguesas')" data-cat="hamburguesas" class="menu-tab bg-marchCard hover:bg-neutral-800 text-white px-5 py-2.5 rounded-full text-sm font-bold uppercase tracking-wider border border-white/10 transition-all">Hamburguesas y Boneless</button>
        <button onclick="filterMenu('bebidas')" data-cat="bebidas" class="menu-tab bg-marchCard hover:bg-neutral-800 text-white px-5 py-2.5 rounded-full text-sm font-bold uppercase tracking-wider border border-white/10 transition-all">Bebidas y Malteadas</button>
      </div>

      <!-- 1. LOS CLASICOS -->
      <div class="menu-section mb-16" data-section="clasicos">
        <div class="flex items-center justify-between border-b-2 border-marchYellow/40 pb-3 mb-8">
          <h3 class="font-display text-4xl text-marchYellow tracking-wide">🌯 PERCHERONES — LOS CLÁSICOS</h3>
          <span class="text-xs font-bold uppercase text-gray-400 hidden sm:inline">Tamaños: Chico • Mediano • Grande</span>
        </div>
        <div id="grid-clasicos" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
      </div>

      <!-- 2. LOS ESPECIALES + ENVUELVE TU PERCHERON -->
      <div class="menu-section mb-16" data-section="especiales">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b-2 border-marchOrange/50 pb-3 mb-8 gap-2">
          <h3 class="font-display text-4xl text-marchOrange tracking-wide">🔥 PERCHERONES — LOS ESPECIALES</h3>
          <span class="text-xs font-bold uppercase text-marchYellow">¡Los más pesados de La H!</span>
        </div>
        <div id="grid-especiales" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8"></div>

        <!-- Envuelve tu Percherón Banner -->
        <div class="bg-gradient-to-r from-marchOrange/25 via-marchYellow/15 to-marchOrange/25 border border-marchYellow/50 rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between gap-6">
          <div>
            <span class="bg-marchYellow text-marchDark text-xs font-black uppercase px-3 py-1 rounded-full">Extra Sabor</span>
            <h4 class="font-display text-3xl text-white mt-2">ENVUELVE TU PERCHERÓN</h4>
            <p class="text-gray-300 text-sm">Lleva cualquier percherón al siguiente nivel envolviéndolo por fuera:</p>
          </div>
          <div class="flex flex-wrap gap-4">
            <button onclick="addToCart('Extra: Costra de Queso (Envuelve tu Percherón)', 40)" class="bg-marchDark hover:bg-neutral-900 border border-marchYellow px-5 py-3 rounded-xl text-left transition-transform active:scale-95">
              <span class="block text-xs text-gray-400 uppercase font-bold">Agregar Extra</span>
              <span class="font-extrabold text-marchYellow">Costra de Queso — $40</span>
            </button>
            <button onclick="addToCart('Extra: Envuelto en Tocino (Envuelve tu Percherón)', 45)" class="bg-marchDark hover:bg-neutral-900 border border-marchYellow px-5 py-3 rounded-xl text-left transition-transform active:scale-95">
              <span class="block text-xs text-gray-400 uppercase font-bold">Agregar Extra</span>
              <span class="font-extrabold text-marchYellow">Tocino — $45</span>
            </button>
          </div>
        </div>
      </div>

      <!-- 3. HAMBURGUESAS, BONELESS Y PAPAS -->
      <div class="menu-section mb-16" data-section="hamburguesas">
        <div class="border-b-2 border-marchYellow/40 pb-3 mb-8">
          <h3 class="font-display text-4xl text-marchYellow tracking-wide">🍔 HAMBURGUESAS, BONELESS Y PAPAS</h3>
        </div>
        <div id="grid-hamburguesas" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
      </div>

      <!-- 4. BEBIDAS Y MALTEADAS -->
      <div class="menu-section" data-section="bebidas">
        <div class="border-b-2 border-marchOrange/50 pb-3 mb-8">
          <h3 class="font-display text-4xl text-marchOrange tracking-wide">🥤 BEBIDAS, AGUAS Y MALTEADAS</h3>
        </div>
        <div id="grid-bebidas" class="grid md:grid-cols-2 lg:grid-cols-4 gap-6"></div>
      </div>
    </div>
  </section>

  <!-- CONTACTO Y UBICACION -->
  <section id="contacto" class="py-20 bg-neutral-950 border-t border-marchYellow/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center">
      <div class="space-y-6">
        <span class="text-marchOrange font-extrabold uppercase tracking-widest text-sm">Visítanos o Pide a Domicilio</span>
        <h2 class="font-display text-5xl sm:text-6xl text-marchYellow">UBICACIÓN Y CONTACTO</h2>
        <p class="text-gray-300 text-lg">Estamos listos para atender tu antojo en Hermosillo. Contáctanos por WhatsApp o síguenos en nuestras redes sociales.</p>

        <div class="space-y-4">
          <div class="glass-card p-5 rounded-2xl flex items-start gap-4">
            <span class="text-3xl">📍</span>
            <div>
              <h4 class="font-bold text-marchYellow uppercase text-sm">Dirección</h4>
              <p class="text-white font-semibold">Cabo San Antonio #594 entre Sóstenes Rocha, Hermosillo, Sonora, México.</p>
              <a href="https://www.google.com/maps/search/?api=1&query=Cabo+San+Antonio+594+Sostenes+Rocha+Hermosillo+Sonora" target="_blank" rel="noopener" class="inline-block mt-2 text-xs font-extrabold uppercase text-marchOrange hover:underline">Abrir en Google Maps →</a>
            </div>
          </div>

          <div class="glass-card p-5 rounded-2xl flex items-start gap-4">
            <span class="text-3xl">📱</span>
            <div>
              <h4 class="font-bold text-marchYellow uppercase text-sm">WhatsApp Pedidos</h4>
              <a href="https://wa.me/526623530254" target="_blank" rel="noopener" class="text-white font-extrabold text-xl hover:text-green-400 transition-colors">662 353 0254</a>
            </div>
          </div>

          <div class="grid sm:grid-cols-2 gap-4">
            <a href="https://www.facebook.com/p/La-March-61563272223146/" target="_blank" rel="noopener" class="glass-card p-5 rounded-2xl flex items-center gap-4 hover:border-blue-500 transition-colors">
              <span class="text-3xl">📘</span>
              <div>
                <h4 class="font-bold text-marchYellow uppercase text-xs">Facebook</h4>
                <p class="text-white font-bold">La March</p>
              </div>
            </a>

            <a href="https://www.instagram.com/la_marchdns/" target="_blank" rel="noopener" class="glass-card p-5 rounded-2xl flex items-center gap-4 hover:border-pink-500 transition-colors">
              <span class="text-3xl">📸</span>
              <div>
                <h4 class="font-bold text-marchYellow uppercase text-xs">Instagram</h4>
                <p class="text-white font-bold">@la_marchdns</p>
              </div>
            </a>
          </div>
        </div>
      </div>

      <div class="rounded-3xl overflow-hidden border-2 border-marchYellow/30 shadow-2xl h-96 bg-marchCard">
        <iframe
          title="Mapa Ubicación La March Hermosillo"
          src="https://www.google.com/maps?q=Cabo+San+Antonio+594,+Hermosillo,+Sonora,+Mexico&output=embed"
          width="100%"
          height="100%"
          style="border:0;"
          allowfullscreen=""
          loading="lazy">
        </iframe>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-black py-10 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-6">
      <div class="flex items-center gap-3">
        <img src="<?php echo esc_url($logo_url); ?>" alt="La March Logo" class="w-12 h-12 rounded-full object-cover border border-marchYellow" />
        <div>
          <p class="font-display text-2xl text-marchYellow leading-none">LA MARCH</p>
          <p class="text-xs text-gray-400">Los mejores de la H • Hermosillo, Sonora</p>
        </div>
      </div>
      <p class="text-xs text-gray-500 text-center sm:text-right">
        © <?php echo date('Y'); ?> La March - Los Mejores de la H. Todos los derechos reservados.
      </p>
    </div>
  </footer>

  <!-- CARRITO LATERAL (DRAWER) -->
  <div id="cart-drawer" class="fixed inset-0 z-50 hidden">
    <div onclick="toggleCart()" class="absolute inset-0 bg-black/75 backdrop-blur-sm"></div>
    <div class="absolute right-0 top-0 h-full w-full max-w-md bg-marchCard border-l border-marchYellow/30 p-6 flex flex-col justify-between shadow-2xl">
      <div>
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
          <h3 class="font-display text-3xl text-marchYellow">🛒 TU PEDIDO</h3>
          <button onclick="toggleCart()" class="text-gray-400 hover:text-white text-2xl font-bold">&times;</button>
        </div>
        <div id="cart-items" class="mt-4 space-y-3 max-h-[55vh] overflow-y-auto pr-1">
          <p class="text-gray-400 text-sm text-center py-8">Tu carrito está vacío. ¡Agrega algo delicioso del menú!</p>
        </div>
      </div>

      <div class="border-t border-white/10 pt-4 space-y-4">
        <div>
          <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Notas o salsa para tus boneless / extras:</label>
          <input id="order-notes" type="text" placeholder="Ej. Sin cebolla, salsa Mango Habanero..." class="w-full bg-marchDark border border-white/20 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-marchYellow" />
        </div>
        <div class="flex items-center justify-between text-lg font-black">
          <span>Total Estimado:</span>
          <span id="cart-total" class="text-marchYellow text-2xl">$0</span>
        </div>
        <button onclick="sendWhatsAppOrder()" class="w-full bg-green-600 hover:bg-green-500 text-white font-black uppercase tracking-wider py-3.5 rounded-xl shadow-lg transition-transform active:scale-95">
          Enviar Pedido por WhatsApp
        </button>
      </div>
    </div>
  </div>

  <script>
    const menuData = {
      clasicos: [
        {
          name: "TRADICIONAL",
          desc: "Aguacate, tomate, un toque de mayonesa, queso y carne de res.",
          prices: [{ label: "Chico", price: 140 }, { label: "Mediano", price: 170 }, { label: "Grande", price: 200 }]
        },
        {
          name: "ADOBADO",
          desc: "Aguacate, tomate, un toque de mayonesa, queso y carne adobada.",
          prices: [{ label: "Chico", price: 140 }, { label: "Mediano", price: 170 }, { label: "Grande", price: 200 }]
        },
        {
          name: "CAMPECHANO",
          desc: "Aguacate, tomate, un toque de mayonesa, queso, carne de res y carne adobada.",
          prices: [{ label: "Chico", price: 145 }, { label: "Mediano", price: 180 }, { label: "Grande", price: 210 }]
        },
        {
          name: "ITALIANO",
          desc: "Aguacate, tomate, mayonesa, queso, tocino, jamón, pepperoni y carne de res.",
          prices: [{ label: "Chico", price: 155 }, { label: "Mediano", price: 190 }, { label: "Grande", price: 220 }]
        },
        {
          name: "PHILADELPHIA",
          desc: "Aguacate, tomate, un toque de mayonesa, queso, queso Philadelphia y carne de res.",
          prices: [{ label: "Chico", price: 145 }, { label: "Mediano", price: 180 }, { label: "Grande", price: 210 }]
        },
        {
          name: "PLUS+",
          desc: "Extra aguacate, tomate, un toque de mayonesa, extra queso y extra carne de res.",
          prices: [{ label: "Chico", price: 150 }, { label: "Mediano", price: 185 }, { label: "Grande", price: 215 }]
        },
        {
          name: "NATAL (EL MÁS PEDIDO)",
          badge: "⭐ EL MÁS PEDIDO",
          desc: "Aguacate, tomate, un toque de mayonesa, queso, frijoles, chile verde, cebolla asada y carne de res.",
          prices: [{ label: "Chico", price: 155 }, { label: "Mediano", price: 190 }, { label: "Grande", price: 220 }]
        }
      ],
      especiales: [
        {
          name: "SABRITÓN",
          desc: "Aguacate, mayonesa, extra queso, Sabritas a su elección (Cheetos Flamin' Hot), carne de res y una pequeña costra de queso.",
          prices: [{ label: "Chico", price: 165 }, { label: "Mediano", price: 195 }, { label: "Grande", price: 230 }]
        },
        {
          name: "BONELESS",
          desc: "Aguacate, tomate, con un toque de mayonesa, queso y boneless a tu elección (BBQ, BBQ Spicy, Buffalo o Mango Habanero).",
          prices: [{ label: "Chico", price: 155 }, { label: "Mediano", price: 190 }, { label: "Grande", price: 225 }]
        },
        {
          name: "EL GORDO FELIZ",
          badge: "🔥 DE LOS MÁS DUROS",
          desc: "Aguacate, mayonesa, queso, salchicha para asar, tocino, carne de res y adobada (Extra boneless +$25 pesos).",
          prices: [{ label: "Chico", price: 180 }, { label: "Mediano", price: 220 }, { label: "Grande", price: 270 }]
        },
        {
          name: "EL CHICANO",
          desc: "Aguacate, tomate, mayonesa, queso, salchicha para asar, boneless (BBQ, BBQ Spicy, Buffalo o Mango Habanero) y carne asada.",
          prices: [{ label: "Chico", price: 165 }, { label: "Mediano", price: 200 }, { label: "Grande", price: 230 }]
        },
        {
          name: "LA MARCH",
          badge: "👑 LA DE LA CASA",
          desc: "Aguacate, tomate, mayonesa, un chile verde tatemado entero, EXTRA DEL EXTRA QUESO y carne de res.",
          prices: [{ label: "Chico", price: 165 }, { label: "Mediano", price: 200 }, { label: "Grande", price: 230 }]
        }
      ],
      hamburguesas: [
        {
          name: "HAMBURGUESA SENCILLA (RES O POLLO EMPANIZADO)",
          desc: "Pan de hamburguesa, queso amarillo, queso manchego, aguacate, lechuga, tomate, mayonesa y carne.",
          prices: [{ label: "S/Tocino", price: 120 }, { label: "C/Tocino", price: 135 }, { label: "Doble Carne (+$35)", price: 155 }]
        },
        {
          name: "HAMBURGUESA BONELESS",
          desc: "Pan de hamburguesa, queso amarillo, queso manchego, aguacate, lechuga, tomate, mayonesa, carne y boneless (BBQ, Spicy BBQ, Buffalo o Mango Habanero).",
          prices: [{ label: "S/Tocino", price: 140 }, { label: "C/Tocino", price: 155 }, { label: "Doble Carne (+$35)", price: 175 }]
        },
        {
          name: "PAPA BONELESS",
          desc: "Papas sazonadas con boneless bañados en tu salsa preferida (BBQ, Spicy BBQ, Buffalo o Mango Habanero), acompañado con salsa ranch y queso amarillo.",
          prices: [{ label: "Platillo", price: 140 }]
        },
        {
          name: "ORDEN DE BONELESS (280G)",
          desc: "280g de boneless bañados en tu salsa preferida (BBQ, Spicy BBQ, Buffalo o Mango Habanero) acompañado de aderezo ranch y zanahoria.",
          prices: [{ label: "Orden", price: 145 }]
        },
        {
          name: "ORDEN DE PAPAS",
          desc: "Papas sazonadas crujientes. Incluye queso amarillo.",
          prices: [{ label: "Orden", price: 65 }]
        },
        {
          name: "PAPAS CON CARNE",
          desc: "Chingo de papas sazonadas con carne con sus respectivos aderezos (queso amarillo, salsa de chile poblano, cilantro y catsup).",
          prices: [{ label: "Orden", price: 135 }, { label: "Bolsa de Salsas", price: 10 }]
        }
      ],
      bebidas: [
        {
          name: "AGUAS MINERALES PREPARADAS",
          desc: "Sabores: Limonada, Limonada de fresa, Uvola, Azulito, Sandía y Ponche de frutas.",
          prices: [{ label: "Preparada", price: 50 }]
        },
        {
          name: "AGUAS DE SABOR",
          desc: "Limonada, Limonada de fresa, Uvola, Azulito, Sandía, Ponche de frutas, Tamarindo, Té de limón, Horchata y Jamaica.",
          prices: [{ label: "Vaso", price: 40 }]
        },
        {
          name: "MALTEADAS",
          desc: "Cremosas y bien frías preparadas al momento.",
          prices: [
            { label: "Plátano c/Chocolate", price: 70 },
            { label: "Fresa", price: 70 },
            { label: "Nutella", price: 75 },
            { label: "Crema de Cacahuate", price: 75 },
            { label: "Oreo", price: 90 }
          ]
        },
        {
          name: "SODAS (COCA-COLA 600 ML)",
          desc: "Refresco bien helado de 600 ml.",
          prices: [{ label: "600 ml", price: 27 }]
        }
      ]
    };

    function renderMenu() {
      Object.keys(menuData).forEach(category => {
        const container = document.getElementById(`grid-${category}`);
        if (!container) return;
        container.innerHTML = menuData[category].map(item => `
          <div class="glass-card rounded-2xl p-6 flex flex-col justify-between hover:border-marchYellow/60 transition-all">
            <div>
              ${item.badge ? `<span class="inline-block bg-marchYellow text-marchDark text-[11px] font-black uppercase px-2.5 py-0.5 rounded-full mb-2">${item.badge}</span>` : ''}
              <h4 class="font-display text-2xl sm:text-3xl text-white tracking-wide">${item.name}</h4>
              <p class="text-gray-400 text-sm mt-2 leading-relaxed">${item.desc}</p>
            </div>
            <div class="mt-5 pt-4 border-t border-white/10 flex flex-wrap gap-2">
              ${item.prices.map(p => `
                <button onclick="addToCart('${item.name.replace(/'/g, "\'")} (${p.label})', ${p.price})"
                  class="flex-1 min-w-[90px] bg-marchDark hover:bg-marchYellow hover:text-marchDark border border-marchYellow/40 rounded-xl px-3 py-2 text-center transition-colors group">
                  <span class="block text-[11px] uppercase font-bold text-gray-400 group-hover:text-marchDark">${p.label}</span>
                  <span class="font-black text-base text-marchYellow group-hover:text-marchDark">$${p.price}</span>
                </button>
              `).join('')}
            </div>
          </div>
        `).join('');
      });
    }

    function filterMenu(category) {
      document.querySelectorAll('.menu-tab').forEach(btn => {
        if (btn.dataset.cat === category) {
          btn.classList.add('tab-active');
          btn.classList.remove('bg-marchCard', 'text-white');
        } else {
          btn.classList.remove('tab-active');
          btn.classList.add('bg-marchCard', 'text-white');
        }
      });

      document.querySelectorAll('.menu-section').forEach(sec => {
        if (category === 'all' || sec.dataset.section === category) {
          sec.style.display = 'block';
        } else {
          sec.style.display = 'none';
        }
      });
    }

    let cart = [];

    function toggleCart() {
      const drawer = document.getElementById('cart-drawer');
      drawer.classList.toggle('hidden');
    }

    function addToCart(name, price) {
      const existing = cart.find(i => i.name === name);
      if (existing) {
        existing.qty += 1;
      } else {
        cart.push({ name, price, qty: 1 });
      }
      updateCartUI();
    }

    function changeQty(index, delta) {
      cart[index].qty += delta;
      if (cart[index].qty <= 0) {
        cart.splice(index, 1);
      }
      updateCartUI();
    }

    function updateCartUI() {
      const countEl = document.getElementById('cart-count');
      const itemsEl = document.getElementById('cart-items');
      const totalEl = document.getElementById('cart-total');

      const totalQty = cart.reduce((acc, i) => acc + i.qty, 0);
      const totalPrice = cart.reduce((acc, i) => acc + (i.price * i.qty), 0);

      countEl.textContent = totalQty;
      totalEl.textContent = `$${totalPrice}`;

      if (cart.length === 0) {
        itemsEl.innerHTML = `<p class="text-gray-400 text-sm text-center py-8">Tu carrito está vacío. ¡Agrega algo delicioso del menú!</p>`;
        return;
      }

      itemsEl.innerHTML = cart.map((item, idx) => `
        <div class="bg-marchDark border border-white/10 rounded-xl p-3 flex items-center justify-between gap-3">
          <div>
            <p class="font-bold text-sm text-white">${item.name}</p>
            <p class="text-xs text-marchYellow font-extrabold">$${item.price} c/u</p>
          </div>
          <div class="flex items-center gap-2">
            <button onclick="changeQty(${idx}, -1)" class="w-7 h-7 rounded-lg bg-neutral-800 hover:bg-neutral-700 font-bold">-</button>
            <span class="font-extrabold text-sm w-5 text-center">${item.qty}</span>
            <button onclick="changeQty(${idx}, 1)" class="w-7 h-7 rounded-lg bg-marchYellow text-marchDark font-bold">+</button>
          </div>
        </div>
      `).join('');
    }

    function sendWhatsAppOrder() {
      if (cart.length === 0) {
        alert("Agrega al menos un platillo del menú antes de enviar tu pedido.");
        return;
      }
      const notes = document.getElementById('order-notes').value.trim();
      let message = "¡Hola *La March - Los mejores de la H*! Quiero hacer el siguiente pedido:%0A%0A";
      let total = 0;
      cart.forEach(item => {
        const sub = item.price * item.qty;
        total += sub;
        message += `• ${item.qty}x ${item.name} — $${sub}%0A`;
      });
      message += `%0A*Total Estimado:* $${total}`;
      if (notes) {
        message += `%0A*Notas / Salsas:* ${encodeURIComponent(notes)}`;
      }
      window.open(`https://wa.me/526623530254?text=${message}`, '_blank');
    }

    renderMenu();
  </script>
  <?php if (function_exists('wp_footer')) { wp_footer(); } ?>
</body>
</html>
