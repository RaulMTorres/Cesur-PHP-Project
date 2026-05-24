<?php
/**
 * react-assets.php
 * ----------------
 * Helper para incluir el bundle generado por `npm run build` desde PHP.
 *
 * Create React App produce archivos con hash en el nombre (ej.
 * main.8d3f1c2a.js) para forzar el refresco en navegadores cuando el
 * código cambia. Para no tener que editar los PHP en cada build, leemos
 * `frontend/build/asset-manifest.json` y sacamos las rutas dinámicamente.
 *
 * Uso desde otro PHP:
 *   <?php include __DIR__ . '/react-assets.php'; render_react_assets(); ?>
 *
 * Si todavía no has hecho `npm run build`, este helper imprime un aviso
 * comentado en HTML en vez de romper la página.
 */

function render_react_assets() {
    $manifestPath = __DIR__ . '/frontend/build/asset-manifest.json';

    if (!file_exists($manifestPath)) {
        echo "<!-- React build no encontrado. Ejecuta: cd frontend && npm install && npm run build -->\n";
        return;
    }

    $manifest = json_decode(file_get_contents($manifestPath), true);
    if (!isset($manifest['files'])) {
        echo "<!-- asset-manifest.json mal formado -->\n";
        return;
    }

    $base = 'frontend/build';
    $css  = $manifest['files']['main.css'] ?? null;
    $js   = $manifest['files']['main.js']  ?? null;

    if ($css) {
        echo '<link rel="stylesheet" href="' . htmlspecialchars($base . $css) . "\">\n";
    }
    if ($js) {
        // defer => el script se ejecuta después de parsear el HTML,
        // así seguro que los divs de montaje ya existen en el DOM.
        echo '<script defer src="' . htmlspecialchars($base . $js) . "\"></script>\n";
    }
}
