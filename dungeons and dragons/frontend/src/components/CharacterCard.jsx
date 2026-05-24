import React, { useEffect, useState } from "react";
import "./CharacterCard.css";

/**
 * CharacterCard
 * -------------
 * Reemplaza la sección del personaje en `resultado.php`.
 *
 * Props (vienen del PHP a través de data-* en el div #character-card-root):
 *   - name, race, characterClass, weapon, image: strings
 *   - attributes: { [atributo]: number }  → 6 atributos D&D
 *   - skills:     { [habilidad]: number } → habilidades seleccionadas
 *
 * Decisiones de UI:
 *   - Las barras se animan SOLO al montar el componente (no en cada render).
 *     Para eso usamos useEffect con un setTimeout pequeño que cambia la
 *     anchura del 0% al valor real → CSS hace la transición.
 *   - Los atributos van de 3 a 20 en D&D (3d6 + bonus de raza), así que
 *     normalizamos la barra contra 20.
 *   - Las habilidades en este juego van de 2 a 5, normalizamos contra 5.
 */
function CharacterCard({
  name,
  race,
  characterClass,
  weapon,
  image,
  attributes = {},
  skills = {},
}) {
  // Truco para animar al entrar: empezamos con `mounted=false` y al primer
  // tick lo ponemos a true. Las barras transicionan del 0 a su valor real.
  const [mounted, setMounted] = useState(false);
  useEffect(() => {
    const id = requestAnimationFrame(() => setMounted(true));
    return () => cancelAnimationFrame(id);
  }, []);

  const trasfondo = `${name}, un ${race} ${characterClass}, nació en una aldea remota donde las dificultades de la vida lo forjaron como un individuo resiliente. Tras eventos trascendentales, desarrolló habilidades únicas y adoptó su rol en la lucha por un mundo mejor.`;

  return (
    <div className="dnd-component character-card">
      <div className="character-card__hero">
        {image && (
          <img
            src={image}
            alt={`Retrato de ${race}`}
            className="character-card__portrait"
          />
        )}
        <div className="character-card__intro">
          <h2 className="character-card__title">
            {name} <span>el</span> {race} {characterClass}
          </h2>
          <p className="character-card__story">{trasfondo}</p>
          <p className="character-card__weapon">
            <strong>Arma principal:</strong> {weapon}
          </p>
        </div>
      </div>

      <section className="character-card__section">
        <h3>Atributos</h3>
        <div className="character-card__stats">
          {Object.entries(attributes).map(([attr, value]) => {
            const pct = Math.min((value / 20) * 100, 100);
            return (
              <div key={attr} className="stat">
                <div className="stat__row">
                  <span className="stat__name">{attr}</span>
                  <span className="stat__value">{value}</span>
                </div>
                <div className="stat__bar">
                  <div
                    className="stat__bar-fill"
                    style={{ width: mounted ? `${pct}%` : "0%" }}
                  />
                </div>
              </div>
            );
          })}
        </div>
      </section>

      <section className="character-card__section">
        <h3>Habilidades</h3>
        <div className="character-card__skills">
          {Object.entries(skills).map(([skill, value]) => (
            <div key={skill} className="skill-chip" title={`Nivel ${value}/5`}>
              <span className="skill-chip__name">{skill}</span>
              <span className="skill-chip__pips">
                {Array.from({ length: 5 }).map((_, i) => (
                  <i
                    key={i}
                    className="skill-chip__pip"
                    data-on={i < value}
                  />
                ))}
              </span>
            </div>
          ))}
        </div>
      </section>
    </div>
  );
}

export default CharacterCard;
