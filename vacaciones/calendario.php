<div class="card">
    <div class="card-body">
        <div class="calendar-big-container">
            <div class="calendar-big-header">
                <button id="prev-month" class="calendar-big-nav-button">&#10094;</button>
                <h2 id="month-year"></h2>
                <button id="next-month" class="calendar-big-nav-button">&#10095;</button>
            </div>
            <div class="calendar-big-weekdays">
                <div>Lun</div>
                <div>Mar</div>
                <div>Mié</div>
                <div>Jue</div>
                <div>Vie</div>
                <div>Sáb</div>
                <div>Dom</div>
            </div>
            <div id="calendar-days" class="calendar-big-days"></div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Variables globales
        const currentDate = new Date()
        let events = []

        // Nombres de los meses en español
        const monthNames = [
            "Enero",
            "Febrero",
            "Marzo",
            "Abril",
            "Mayo",
            "Junio",
            "Julio",
            "Agosto",
            "Septiembre",
            "Octubre",
            "Noviembre",
            "Diciembre",
        ]

        // Elementos DOM
        const monthYearElement = document.getElementById("month-year")
        const calendarDaysElement = document.getElementById("calendar-days")
        const prevMonthButton = document.getElementById("prev-month")
        const nextMonthButton = document.getElementById("next-month")

        // Eventos de navegación
        prevMonthButton.addEventListener("click", () => {
            currentDate.setMonth(currentDate.getMonth() - 1)
            renderCalendar()
        })

        nextMonthButton.addEventListener("click", () => {
            currentDate.setMonth(currentDate.getMonth() + 1)
            renderCalendar()
        })

        // Función para cargar eventos (simulando la carga desde un JSON)
        function loadEvents() {
            $.ajax({
                url: 'vacaciones/api/eventos_calendario.php',
                method: 'GET',
                dataType: 'json',
                success: function (response) {
                    // Parsear el JSON
                    events = response;

                    // Procesar eventos para asegurar que tengan formato de fecha correcto
                    events.forEach((event) => {
                        event.startDate = new Date(event.start)
                        if (event.end) {
                            event.endDate = new Date(event.end)
                        } else {
                            // For events with only a start date, set endDate equal to startDate
                            event.endDate = new Date(event.start)
                            // Set the hours to end of day to ensure the event shows up
                            event.endDate.setHours(23, 59, 59, 999)
                        }
                    })
                }
            });

        }

        // Función para renderizar el calendario
        function renderCalendar() {
            // Actualizar el encabezado del mes y año
            monthYearElement.textContent = `${monthNames[currentDate.getMonth()]} ${currentDate.getFullYear()}`

            // Limpiar días anteriores
            calendarDaysElement.innerHTML = ""

            // Obtener el primer día del mes
            const firstDayOfMonth = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1)

            // Obtener el último día del mes
            const lastDayOfMonth = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0)

            // Ajustar para que la semana comience en lunes (0 = lunes, 6 = domingo)
            let firstDayIndex = firstDayOfMonth.getDay() - 1
            if (firstDayIndex < 0) firstDayIndex = 6 // Si es domingo (0), convertir a 6

            // Calcular días del mes anterior para completar la primera semana
            const prevMonthLastDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 0).getDate()

            // Calcular el número total de días a mostrar
            const totalDays = 42 // 6 semanas * 7 días

            // Fecha actual para resaltar el día de hoy
            const today = new Date()

            // Generar los días del calendario
            for (let i = 0; i < totalDays; i++) {
                const dayElement = document.createElement("div")
                dayElement.classList.add("calendar-big-day")

                // Calcular qué día mostrar
                let dayNumber
                let dayDate

                if (i < firstDayIndex) {
                    // Días del mes anterior
                    dayNumber = prevMonthLastDay - firstDayIndex + i + 1
                    dayElement.classList.add("calendar-big-other-month")
                    dayDate = new Date(currentDate.getFullYear(), currentDate.getMonth() - 1, dayNumber)
                } else if (i >= firstDayIndex && i < firstDayIndex + lastDayOfMonth.getDate()) {
                    // Días del mes actual
                    dayNumber = i - firstDayIndex + 1
                    dayDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), dayNumber)

                    // Verificar si es hoy
                    if (
                        dayDate.getDate() === today.getDate() &&
                        dayDate.getMonth() === today.getMonth() &&
                        dayDate.getFullYear() === today.getFullYear()
                    ) {
                        dayElement.classList.add("calendar-big-today")
                    }
                } else {
                    // Días del mes siguiente
                    dayNumber = i - firstDayIndex - lastDayOfMonth.getDate() + 1
                    dayElement.classList.add("calendar-big-other-month")
                    dayDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, dayNumber)
                }

                // Crear el número del día
                const dayNumberElement = document.createElement("div")
                dayNumberElement.classList.add("calendar-big-day-number")
                dayNumberElement.textContent = dayNumber
                dayElement.appendChild(dayNumberElement)

                // Añadir eventos para este día
                addEventsToDay(dayElement, dayDate)

                // Añadir el día al calendario
                calendarDaysElement.appendChild(dayElement)
            }
        }

        // Función para añadir eventos a un día específico
        function addEventsToDay(dayElement, date) {
            // Create a date at the start of the day for comparison
            const startOfDay = new Date(date)
            startOfDay.setHours(0, 0, 0, 0)

            // Create a date at the end of the day for comparison
            const endOfDay = new Date(date)
            endOfDay.setHours(23, 59, 59, 999)

            // Filtrar eventos para este día
            const dayEvents = events.filter((event) => {
                // Check if the event overlaps with this day
                return event.startDate <= endOfDay && event.endDate >= startOfDay
            })

            // Añadir cada evento al día
            dayEvents.forEach((event) => {
                const eventElement = document.createElement("div")
                eventElement.classList.add("calendar-big-event")
                eventElement.textContent = event.title
                eventElement.style.backgroundColor = event.color

                // Añadir tooltip con información completa
                eventElement.title = `${event.title}\nFecha: ${formatDate(date)}`

                // Añadir el evento al día
                dayElement.appendChild(eventElement)
            })
        }

        // Función para formatear fechas
        function formatDate(date) {
            return `${date.getDate()} de ${monthNames[date.getMonth()]} de ${date.getFullYear()}`
        }

        // Inicializar el calendario
        loadEvents();
        setTimeout(function () {
            renderCalendar();
        }, 300);
    })
</script>

