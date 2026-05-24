# Dungeons & Dragons – Forjador de héroes (PHP + React)

Mini-app para crear personajes de D&D. El backend está hecho con **PHP nativo** (sin framework) usando sesiones para llevar al usuario a través de un flujo de 5 pantallas, y dos pantallas del front se han enriquecido con **componentes React** para mejorar la UX (validación en tiempo real y animaciones).

---

## 1. Cómo lanzar el proyecto (PHP solo)

El proyecto funciona perfectamente sin React. Para arrancar solo el back:

```bash
# Desde la carpeta del proyecto
cd "C:\Users\anavi\Desktop\Proyectos\dungeons and dragons"
php -S localhost:8000
```

Abre `http://localhost:8000/index.php` en el navegador. Si no tienes PHP instalado, instálalo desde <https://windows.php.net/download/> o usa XAMPP.

**Recomendación:** si tu carpeta se llama "dungeons and dragons" con espacios, considera renombrarla a `dungeons-and-dragons`. Los espacios obligan a usar URLs codificadas (`%20`) y complican el debug.

---

## 2. Cómo lanzar el proyecto con React

Los componentes React son **opcionales**: si no compilas el bundle, los PHP siguen funcionando porque hay un `<noscript>` con la versión clásica.

### Primera vez (instalación):

```bash
cd frontend
npm install
```

Esto instala React, react-dom y react-scripts (Create React App). Tarda un par de minutos.

### Desarrollo (con hot reload):

```bash
npm start
```

Abre `http://localhost:3000` y verás los componentes en aislado (sin el PHP). Útil para iterar UI rápido. Cualquier cambio en `src/` se refleja automáticamente.

### Build de producción (para integrarlo con el PHP):

```bash
npm run build
```

Esto genera la carpeta `frontend/build/` con el bundle minificado. El helper `react-assets.php` lo encuentra solo (lee `asset-manifest.json`), así que en cuanto hagas build los `pagina4.php` y `resultado.php` ya cargan React.

**Flujo completo cada vez que cambies un componente React:**

1. Edita `frontend/src/components/...`
2. `cd frontend && npm run build`
3. Recarga la página PHP en el navegador

---

## 3. Estructura del proyecto

```
dungeons and dragons/
├── index.php             # Pantalla 1: nombre del personaje
├── pagina1.php           # Pantalla 2: raza (random)
├── pagina2.php           # Pantalla 3: clase y arma (random)
├── pagina3.php           # Pantalla 4: tirada de atributos
├── pagina4.php           # Pantalla 5: habilidades  ← usa React (SkillSelector)
├── resultado.php         # Pantalla 6: ficha final  ← usa React (CharacterCard)
├── react-assets.php      # Helper para inyectar el bundle React
├── imagenesDYD/          # Imágenes de razas y fondo
├── VideosDYD/            # Vídeos (no usados actualmente en el código)
└── frontend/
    ├── package.json
    ├── public/
    │   └── index.html    # Sandbox para `npm start` en aislado
    ├── src/
    │   ├── index.js                  # Entry point, monta los componentes
    │   ├── styles/shared.css         # Variables CSS y estilos comunes
    │   └── components/
    │       ├── SkillSelector.jsx     # Selector de habilidades (pagina4)
    │       ├── SkillSelector.css
    │       ├── CharacterCard.jsx     # Ficha del héroe (resultado)
    │       └── CharacterCard.css
    └── build/            # Generado por `npm run build` (no committeado)
```

---

## 4. Decisiones técnicas (las que defenderías en una entrevista)

### ¿Por qué no rehacer todo en React?

El back ya funciona, las sesiones PHP llevan bien el flujo, y la mayoría de pantallas son formularios simples sin interactividad compleja. Reescribirlo todo añade complejidad (necesitaría una API REST, CORS, manejo de sesión en cliente...) sin ganancia clara para el usuario. **React solo donde aporta valor**: validación en vivo y animaciones.

### ¿Cómo pasan los datos del PHP a React sin API?

A través de atributos `data-*` en el div de montaje. El PHP serializa los datos como JSON con `htmlspecialchars($..., ENT_QUOTES)` y el JS los lee con `node.dataset.xxx` + `JSON.parse`. **Ventaja:** no necesitas un endpoint extra; el HTML viaja con los datos ya embebidos (mejor TTFB y SEO).

### ¿Por qué Create React App si Vite es más moderno?

Decisión consciente: CRA tiene más documentación en español y es lo que más se ve en proyectos heredados. En una entrevista junior está bien defenderlo así, pero también deberías saber que **hoy se recomienda Vite** porque arranca en milisegundos y el bundle final es más pequeño. Si quieres migrar más adelante, los componentes (`.jsx` y `.css`) son los mismos — solo cambia la configuración del bundler.

### Seguridad

- El cliente valida (entre 4 y 8 habilidades) **para UX**, pero el PHP también valida en `pagina4.php` líneas 32-46. **Nunca confíes solo en el cliente.**
- Todas las salidas del PHP usan `htmlspecialchars` para evitar XSS.
- Los datos sensibles del personaje viven en `$_SESSION`, no en cookies (excepto el nombre, que sí va en cookie por compatibilidad con el código original).

### Cache busting

`react-scripts build` añade hashes al nombre de los archivos (`main.8d3f1c2a.js`). Así, cuando rebuildas, los navegadores no sirven la versión cacheada. El helper PHP lee `asset-manifest.json` para encontrar el archivo actual.

---

## 5. Qué falta / próximos pasos

Cosas que mencionarías en una entrevista como "lo siguiente que haría":

- **Tests**: añadir Jest + React Testing Library para los dos componentes (CRA ya lo soporta out of the box con `npm test`).
- **Persistencia real**: ahora los personajes se pierden al cerrar sesión. Una BD ligera (SQLite) sería el siguiente paso.
- **Migrar a Vite**: por velocidad de desarrollo.
- **TypeScript**: tipar los props de los componentes (sobre todo `attributes` y `skills`).
- **Accesibilidad**: revisar contraste, navegación por teclado en `SkillSelector`, atributos ARIA en las barras (ya hay un `role="progressbar"`, pero faltan más).
- **Tests E2E**: con Cypress o Playwright recorriendo el flujo completo de las 6 pantallas.

---

## 6. Comandos resumen (chuleta)

| Acción | Comando |
| --- | --- |
| Arrancar solo el back PHP | `php -S localhost:8000` |
| Instalar dependencias React (1 vez) | `cd frontend && npm install` |
| Desarrollar React en aislado | `cd frontend && npm start` |
| Compilar React para producción | `cd frontend && npm run build` |
| Lanzar tests de React | `cd frontend && npm test` |
