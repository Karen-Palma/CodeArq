const grid = document.getElementById("calendarGrid");

let viewDate = new Date(); // mes actual

function startOfMonth(d){
  return new Date(d.getFullYear(), d.getMonth(), 1);
}
function endOfMonth(d){
  return new Date(d.getFullYear(), d.getMonth() + 1, 0);
}

function renderCalendar(date){
  grid.innerHTML = "";

  const first = startOfMonth(date);
  const last  = endOfMonth(date);

  // Índice del día: 0=Domingo ... 6=Sábado
  const startWeekday = first.getDay();
  const totalDays = last.getDate();

  // Queremos 42 celdas (6 filas * 7 col)
  const totalCells = 42;

  // Día inicial a mostrar (incluye los del mes anterior)
  const firstCellDate = new Date(first);
  firstCellDate.setDate(first.getDate() - startWeekday);

  for (let i = 0; i < totalCells; i++){
    const cellDate = new Date(firstCellDate);
    cellDate.setDate(firstCellDate.getDate() + i);

    const cell = document.createElement("div");
    cell.className = "cell";

    // marcar los que no son del mes en vista
    if (cellDate.getMonth() !== date.getMonth()){
      cell.classList.add("is-out");
    }

    cell.innerHTML = `
      <div class="date">${cellDate.getDate()}</div>
      <!-- aquí podrías listar eventos -->
    `;

    grid.appendChild(cell);
  }
}

renderCalendar(viewDate);

// (Opcional) futuros atajos para mes anterior/siguiente
// document.addEventListener("keydown", (e) => {
//   if (e.key === "ArrowLeft") { viewDate.setMonth(viewDate.getMonth() - 1); renderCalendar(viewDate); }
//   if (e.key === "ArrowRight"){ viewDate.setMonth(viewDate.getMonth() + 1); renderCalendar(viewDate); }
// });
