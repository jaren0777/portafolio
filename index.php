<?php
// Definir datos de trabajos (semana, tema, descripción y enlace)
$trabajos = [
  1 => [
    "titulo" => "Semana 1 - Introducción al curso",
    "descripcion" => "Presentación del curso y creación del entorno de trabajo.",
    "enlace" => "#"
  ],
  2 => [
    "titulo" => "Semana 2 - Fundamentos básicos",
    "descripcion" => "Conceptos iniciales y primeros ejercicios prácticos.",
    "enlace" => "#"
  ],
  3 => [
    "titulo" => "Semana 3 - Desarrollo inicial del proyecto",
    "descripcion" => "Estructura base del sistema y primera implementación.",
    "enlace" => "#"
  ],
  // ... puedes continuar hasta la semana 16
  16 => [
    "titulo" => "Semana 16 - Proyecto final",
    "descripcion" => "Entrega final e integración de todos los módulos.",
    "enlace" => "#"
  ],
];

// Determinar qué semana se está solicitando
$semana = isset($_GET['semana']) ? intval($_GET['semana']) : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portafolio Virtual - <?php echo $semana ? "Semana $semana" : "Inicio"; ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

  <!-- Encabezado -->
  <header class="bg-blue-600 text-white py-4 shadow-md text-center">
    <h1 class="text-3xl font-bold">Portafolio Virtual</h1>
    <p class="text-lg">Jaren Ore de la Cruz</p>
  </header>

  <!-- Contenido principal -->
  <main class="flex flex-1 max-w-6xl mx-auto w-full mt-6 px-4 gap-6">

    <!-- Menú lateral -->
    <aside class="w-1/5 bg-white rounded-xl shadow-md p-4 hidden md:block">
      <h2 class="font-semibold text-blue-700 mb-3 text-center">📅 Semanas</h2>
      <div class="space-y-2">
        <a href="index.php"
           class="block text-center bg-blue-100 hover:bg-blue-200 text-blue-800 py-1 rounded">
          Presentación
        </a>
        <?php for ($i = 1; $i <= 16; $i++): ?>
          <a href="index.php?semana=<?php echo $i; ?>"
             class="block text-center bg-gray-100 hover:bg-blue-500 hover:text-white py-1 rounded">
            Semana <?php echo $i; ?>
          </a>
        <?php endfor; ?>
      </div>
    </aside>

    <!-- Contenedor de contenido -->
    <section class="flex-1">
      <?php if ($semana && isset($trabajos[$semana])): ?>
        <!-- Mostrar contenido dinámico de la semana -->
        <div class="bg-white rounded-xl shadow-lg p-6">
          <h2 class="text-2xl font-bold text-blue-700 mb-2">
            <?php echo $trabajos[$semana]['titulo']; ?>
          </h2>
          <p class="text-gray-700 mb-4">
            <?php echo $trabajos[$semana]['descripcion']; ?>
          </p>
          <a href="<?php echo $trabajos[$semana]['enlace']; ?>"
             target="_blank"
             class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Ver trabajo
          </a>
        </div>
      <?php else: ?>
        <!-- Mostrar presentación principal -->
        <div class="bg-white shadow-lg rounded-xl p-6">
          <h2 class="text-2xl font-semibold mb-3 text-blue-700">👋 Bienvenido/a</h2>
          <p class="text-gray-700 leading-relaxed">
            ¡Hola! Soy <b>Jaren Ore de la Cruz</b>, estudiante del programa de estudio Diseño y Programacion web.  
            En este portafolio encontrarás mis trabajos semanales, desarrollados a lo largo de 16 semanas.  
            Cada trabajo refleja mi aprendizaje, progreso y dedicación durante el curso.
          </p>
        </div>
      <?php endif; ?>
    </section>

  </main>

  <!-- Pie de página -->
  <footer class="bg-blue-600 text-white text-center py-3 mt-6">
    <p>&copy; 2025 [Tu Nombre] — Portafolio Académico</p>
  </footer>

</body>
</html>
