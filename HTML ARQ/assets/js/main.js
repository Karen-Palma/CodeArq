// assets/js/main.js

async function cargarEstadisticas() {
  try {
    const res = await fetch('api/stats.php');
    const json = await res.json();
    if (!json.ok) throw new Error(json.error);

    const d = json.data;
    document.getElementById("stat-activos").textContent = d.proyectos_activos;
    document.getElementById("stat-semana").textContent = d.tareas_semana;
    document.getElementById("stat-cumplimiento").textContent = d.cumplimiento + "%";
    document.getElementById("stat-equipos").textContent = d.equipos;
  } catch (err) {
    console.error("Error cargando estadísticas:", err);
    ["stat-activos","stat-semana","stat-cumplimiento","stat-equipos"].forEach(id=>{
      document.getElementById(id).textContent = "–";
    });
  }
}

document.addEventListener("DOMContentLoaded", cargarEstadisticas);
