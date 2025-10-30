<header class="text-center bg-white p-3 rounded shadow-sm">
  <h1 class="text-primary">Bienvenido a Camas – Mi Sitio Dinámico PHP</h1>
  <p class="text-muted">Usando include() por primera vez</p>
  <?php
  session_start();

$_SESSION['usuario'] = 'juan'; // simulamos usuario logueado

$p = $_GET['p'] ?? 'inicio'; // página actual

  $menu = [
  'inicio' => 'Inicio',
  'contenido' => 'Productos',
  'contacto' => 'Contacto'
  ];
    $menuInicio = [
  'inicio' => 'Inicio',
  'login' => 'Iniciar Sesión',
  'registro' => 'Registrarse',
  'contacto' => 'Contacto'
  ];
  $menuActual = isset($_SESSION['usuario']) ? $menua : $menuActual;
  ?>
  

  <ul class="nav nav-pills">
  <?php foreach ($menuInicio as $clave => $texto): ?>
    <li class="nav-item">
      <a class="nav-link <?= ($p === $clave) ? 'active' : '' ?>"
         href="index.php?p=<?= $clave ?>">
         <?= htmlspecialchars($texto) ?>
      </a>
    </li>
  <?php endforeach; ?>
</header>