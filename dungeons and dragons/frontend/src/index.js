import React from "react";
import { createRoot } from "react-dom/client";
import SkillSelector from "./components/SkillSelector";
import CharacterCard from "./components/CharacterCard";
import "./styles/shared.css";

/**
 * Punto de entrada del bundle.
 *
 * Como sólo queremos React en partes muy concretas del flujo PHP,
 * NO montamos una única SPA. En su lugar, este archivo busca contenedores
 * conocidos (por id) en el DOM y monta el componente correspondiente
 * SOLO si existen en la página actual.
 *
 * Los datos vienen del PHP a través de atributos data-* del propio div.
 * Esto evita tener que montar una API REST aparte: el server-side
 * renderiza el HTML, y React solo se hidrata con esos datos.
 */

// --- SkillSelector (pagina4.php) ---
const skillNode = document.getElementById("skill-selector-root");
if (skillNode) {
  const skills = JSON.parse(skillNode.dataset.skills || "[]");
  const min = Number(skillNode.dataset.min || 4);
  const max = Number(skillNode.dataset.max || 8);

  createRoot(skillNode).render(
    <SkillSelector skills={skills} min={min} max={max} />
  );
}

// --- CharacterCard (resultado.php) ---
const cardNode = document.getElementById("character-card-root");
if (cardNode) {
  const props = {
    name: cardNode.dataset.name,
    race: cardNode.dataset.race,
    characterClass: cardNode.dataset.class,
    weapon: cardNode.dataset.weapon,
    image: cardNode.dataset.image,
    attributes: JSON.parse(cardNode.dataset.attributes || "{}"),
    skills: JSON.parse(cardNode.dataset.skills || "{}"),
  };

  createRoot(cardNode).render(<CharacterCard {...props} />);
}
