import React, { useState, useMemo } from "react";
import "./SkillSelector.css";

/**
 * SkillSelector
 * -------------
 * Reemplaza el listado de checkboxes de `pagina4.php`.
 *
 * Props:
 *   - skills: string[]  → lista de habilidades disponibles (viene del PHP)
 *   - min:    number    → mínimo a seleccionar (4)
 *   - max:    number    → máximo a seleccionar (8)
 *
 * Cómo se integra con el back PHP:
 *   El componente renderiza un <form method="POST"> que envía exactamente los
 *   mismos campos que ya esperaba pagina4.php: name="habilidades[]" con los
 *   valores marcados. Así, la lógica del servidor NO necesita cambios.
 *
 *   La validación nueva (entre min y max) ocurre en cliente para dar UX
 *   inmediata, pero el PHP mantiene su propia validación como red de
 *   seguridad — nunca confíes solo en el cliente.
 */
function SkillSelector({ skills = [], min = 4, max = 8 }) {
  const [selected, setSelected] = useState(new Set());

  const toggle = (skill) => {
    setSelected((prev) => {
      const next = new Set(prev);
      if (next.has(skill)) {
        next.delete(skill);
      } else {
        // No dejamos pasar del máximo: feedback inmediato
        if (next.size >= max) return prev;
        next.add(skill);
      }
      return next;
    });
  };

  const count = selected.size;

  const status = useMemo(() => {
    if (count < min) return { kind: "warn", msg: `Selecciona ${min - count} más para continuar` };
    if (count > max) return { kind: "error", msg: `Te has pasado por ${count - max}` };
    return { kind: "ok", msg: "¡Listo para forjar tu destino!" };
  }, [count, min, max]);

  const isValid = count >= min && count <= max;

  return (
    <div className="dnd-component skill-selector">
      <div className="skill-selector__header">
        <span className="skill-selector__counter" data-status={status.kind}>
          {count} / {max}
        </span>
        <span className="skill-selector__status" data-status={status.kind}>
          {status.msg}
        </span>
      </div>

      {/* progressbar visual del 0 al máximo */}
      <div
        className="skill-selector__progress"
        role="progressbar"
        aria-valuemin={0}
        aria-valuemax={max}
        aria-valuenow={count}
      >
        <div
          className="skill-selector__progress-fill"
          data-status={status.kind}
          style={{ width: `${Math.min((count / max) * 100, 100)}%` }}
        />
      </div>

      {/* El form POSTea al mismo PHP — sin endpoint custom */}
      <form method="POST">
        <ul className="skill-selector__list">
          {skills.map((skill) => {
            const checked = selected.has(skill);
            const blocked = !checked && count >= max;
            return (
              <li key={skill}>
                <label
                  className="skill-selector__item"
                  data-checked={checked}
                  data-blocked={blocked}
                >
                  <input
                    type="checkbox"
                    name="habilidades[]"
                    value={skill}
                    checked={checked}
                    onChange={() => toggle(skill)}
                    disabled={blocked}
                  />
                  <span>{skill}</span>
                </label>
              </li>
            );
          })}
        </ul>

        <button type="submit" disabled={!isValid}>
          Finalizar creación
        </button>
      </form>
    </div>
  );
}

export default SkillSelector;
