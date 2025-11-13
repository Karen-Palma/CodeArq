// assets/js/tasks.js
const API = 'api/tareas.php';

let tasks = [];

const tbody = document.getElementById("taskTableBody");
const filterState = document.getElementById("filterState");
const filterPriority = document.getElementById("filterPriority");
const searchInput = document.getElementById("searchInput");

const addTaskBtn = document.getElementById("addTaskBtn");
const modal = document.getElementById("taskModal");
const saveTaskBtn = document.getElementById("saveTaskBtn");
const taskTitle = document.getElementById("taskTitle");
const taskDesc = document.getElementById("taskDesc");
const taskPriority = document.getElementById("taskPriority");
const taskState = document.getElementById("taskState");
const taskDate = document.getElementById("taskDate");

function badgeEstado(e){
  if (e === 'completada')   return `<span class="badge ok">completada</span>`;
  if (e === 'en_progreso')  return `<span class="badge info">en progreso</span>`;
  return `<span class="badge warn">pendiente</span>`;
}
function badgePrioridad(p){
  if (p === 'alta')  return `<span class="badge prio-high">alta</span>`;
  if (p === 'baja')  return `<span class="badge prio-low">baja</span>`;
  return `<span class="badge prio-mid">media</span>`;
}
function fmtFecha(f){
  if (!f) return '—';
  // yyyy-mm-dd → dd/mm/yyyy
  const [y,m,d] = f.split('-');
  return `${d}/${m}/${y}`;
}

function renderTable(list){
  tbody.innerHTML = "";
  list.forEach(t => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${t.titulo}</td>
      <td>${t.recordatorio || ''}</td>
      <td>${fmtFecha(t.fecha)}</td>
      <td>${badgeEstado(t.estado)}</td>
      <td>${badgePrioridad(t.prioridad)}</td>
      <td class="row">
        <button class="btn small success" data-id="${t.id}" data-action="done">Completar</button>
        <button class="btn small danger" data-id="${t.id}" data-action="delete">Eliminar</button>
      </td>`;
    tbody.appendChild(tr);
  });
}

function applyFilters(){
  const fS = filterState.value;
  const fP = filterPriority.value;
  const q  = searchInput.value.toLowerCase().trim();

  return tasks.filter(t => {
    const okState = (fS === 'all') ? true : t.estado === fS;
    const okPrio  = (fP === 'all') ? true : t.prioridad === fP;
    const okQuery = q ? (
      (t.titulo || '').toLowerCase().includes(q) ||
      (t.recordatorio || '').toLowerCase().includes(q)
    ) : true;
    return okState && okPrio && okQuery;
  });
}

async function fetchTasks(){
  const qs = new URLSearchParams({
    estado: filterState.value,
    prioridad: filterPriority.value,
    q: searchInput.value.trim()
  });
  const res = await fetch(`${API}?${qs.toString()}`);
  const json = await res.json();
  if (!json.ok) throw new Error(json.error || 'Error al listar tareas');
  tasks = json.data;
  renderTable(tasks);
}

async function createTask(payload){
  const res = await fetch(API, {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(payload)
  });
  const json = await res.json();
  if (!json.ok) throw new Error(json.error || 'Error al crear tarea');
}

async function updateState(id, estado){
  const res = await fetch(`${API}?action=update_state`, {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({ id, estado })
  });
  const json = await res.json();
  if (!json.ok) throw new Error(json.error || 'Error al actualizar estado');
}

async function deleteTask(id){
  const res = await fetch(`${API}?action=delete`, {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({ id })
  });
  const json = await res.json();
  if (!json.ok) throw new Error(json.error || 'Error al eliminar');
}

// Eventos
tbody.addEventListener("click", async (e) => {
  const btn = e.target.closest("button[data-action]");
  if (!btn) return;
  const id = Number(btn.dataset.id);
  const action = btn.dataset.action;

  try {
    if (action === "done") {
      await updateState(id, "completada");
    } else if (action === "delete") {
      await deleteTask(id);
    }
    await fetchTasks();
  } catch (err) {
    alert(err.message);
  }
});

filterState.addEventListener("change", fetchTasks);
filterPriority.addEventListener("change", fetchTasks);
searchInput.addEventListener("input", () => renderTable(applyFilters()));

addTaskBtn.addEventListener("click", () => {
  taskTitle.value = "";
  taskDesc.value = "";
  taskPriority.value = "media";
  taskState.value = "pendiente";
  taskDate.value = "";
  modal.showModal();
});

saveTaskBtn.addEventListener("click", async (e) => {
  e.preventDefault();
  if (!taskTitle.value.trim()) return;
  try {
    await createTask({
      titulo: taskTitle.value.trim(),
      recordatorio: taskDesc.value.trim(),
      prioridad: taskPriority.value,
      estado: taskState.value,
      fecha: taskDate.value || null
    });
    modal.close();
    await fetchTasks();
  } catch (err) {
    alert(err.message);
  }
});

// Init
fetchTasks().catch(err => {
  console.error(err);
  tasks = [];
  renderTable(tasks);
});
