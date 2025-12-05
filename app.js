document.addEventListener("DOMContentLoaded", function () {
  // --- ELEMENTS ---
  const taskForm = document.getElementById("task-form");
  const loginForm = document.getElementById("login-form");
  const logoutBtn = document.getElementById("logout-btn");
  const loginSection = document.getElementById("login-section");
  const taskSection = document.getElementById("task-section");

  let currentTaskItem = null;
  let calendarInitialized = false;
  let calendar;

  // --- MODAL ELEMENTS ---
  const editModal = document.getElementById("edit-modal");
  const editTaskInput = document.getElementById("edit-task-text");
  const editCategorySelect = document.getElementById("edit-task-category");
  const editSaveBtn = document.getElementById("edit-save-btn");
  const editCancelBtn = document.getElementById("edit-cancel-btn");

  // --- FUNCTIONS ---
  function updateTaskNumbers() {
    const items = document.querySelectorAll(".task-item .task-text");
    items.forEach((item, index) => {
      const clean = item.textContent.replace(/^\d+\.\s*/, "");
      item.textContent = `${index + 1}. ${clean}`;
    });
  }

  function openEditModal(taskItem, text, category) {
    currentTaskItem = taskItem;
    editTaskInput.value = text;
    editCategorySelect.value = category;
    editModal.style.display = "flex";
  }

  // --- LOGIN ---
  loginForm.addEventListener("submit", function (e) {
    e.preventDefault();

    loginSection.style.display = "none";
    taskSection.style.display = "block";
    logoutBtn.style.display = "inline-block";

    // Initialize calendar
    if (!calendarInitialized) {
      const calendarEl = document.getElementById("calendar");
      calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: "dayGridMonth",
        headerToolbar: {
          left: "prev,next today",
          center: "title",
          right: "dayGridMonth,listWeek",
        },
        events: [],
      });
      calendar.render();
      window.calendar = calendar;
      calendarInitialized = true;
    }
  });

  logoutBtn.addEventListener("click", function () {
    loginSection.style.display = "block";
    taskSection.style.display = "none";
    logoutBtn.style.display = "none";
  });

  // --- ADD TASK ---
  taskForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const taskInput = document.getElementById("task-input");
    const taskText = taskInput.value.trim();
    const categorySelect = document.getElementById("categorySelect");
    const taskCategory = categorySelect.value;
    const dueDateInput = document.getElementById("task-due-date");
    const dueDate = dueDateInput.value;

    if (!taskText) return;

    const taskItem = document.createElement("li");
    taskItem.classList.add("task-item");

    const textSpan = document.createElement("span");
    textSpan.classList.add("task-text");
    textSpan.textContent = taskText;
    textSpan.dataset.category = taskCategory;

    // --- CALENDAR EVENT ---
    let calendarEvent = null;
    if (dueDate && window.calendar) {
      calendarEvent = window.calendar.addEvent({
        title: `${taskText} (${taskCategory})`,
        start: dueDate,
        allDay: true,
      });
    }
    taskItem._calendarEvent = calendarEvent;

    // --- IMPORTANT BUTTON ---
    const importantBtn = document.createElement("button");
    importantBtn.classList.add("icon-btn", "important-btn");
    importantBtn.innerHTML = "★";
    importantBtn.addEventListener("click", function (e) {
      e.stopPropagation();
      taskItem.classList.toggle("important");
      const parent = taskItem.parentElement;
      if (taskItem.classList.contains("important")) {
        parent.insertBefore(taskItem, parent.firstChild);
      } else {
        parent.appendChild(taskItem);
      }
      updateTaskNumbers();
    });

    // --- DELETE BUTTON ---
    const deleteBtn = document.createElement("button");
    deleteBtn.classList.add("icon-btn", "delete-btn");
    deleteBtn.innerHTML = "✕";
    deleteBtn.addEventListener("click", function (e) {
      e.stopPropagation();

      if (taskItem._calendarEvent) {
        taskItem._calendarEvent.remove();
      }

      taskItem.remove();
      updateTaskNumbers();
    });

    // --- EDIT BUTTON ---
    const editBtn = document.createElement("button");
    editBtn.classList.add("icon-btn", "edit-btn");
    editBtn.innerHTML = "✎";
    editBtn.addEventListener("click", function (e) {
      e.stopPropagation();
      const clean = textSpan.textContent.replace(/^\d+\.\s*/, "");
      openEditModal(taskItem, clean, taskCategory);
    });

    // --- COMPLETE TASK ---
    taskItem.addEventListener("click", function () {
      this.classList.toggle("completed");

      if (this._calendarEvent) {
        const eventApi = this._calendarEvent;
        const existing = eventApi.classNames || [];

        if (this.classList.contains("completed")) {
          if (!existing.includes("completed-event")) {
            eventApi.setProp("classNames", [...existing, "completed-event"]);
          }
          confetti({ particleCount: 60, spread: 50, origin: { y: 0.6 } });
        } else {
          eventApi.setProp(
            "classNames",
            existing.filter((c) => c !== "completed-event")
          );
        }
      }

      updateTaskNumbers();
    });

    // --- CONTROLS CONTAINER ---
    const controls = document.createElement("div");
    controls.classList.add("task-controls");
    controls.appendChild(importantBtn);
    controls.appendChild(editBtn);
    controls.appendChild(deleteBtn);

    taskItem.appendChild(textSpan);
    taskItem.appendChild(controls);

    // --- APPEND TO CATEGORY ---
    const list = document.querySelector(`#${taskCategory} .task-list`);
    list.appendChild(taskItem);

    // Reset fields
    taskInput.value = "";
    categorySelect.value = "Work";
    dueDateInput.value = "";

    updateTaskNumbers();
  });

  // --- MODAL SAVE ---
  editSaveBtn.addEventListener("click", () => {
    if (!currentTaskItem) return;

    const newText = editTaskInput.value.trim();
    const newCategory = editCategorySelect.value;
    const textSpan = currentTaskItem.querySelector(".task-text");

    if (!newText) return;

    // Move category if changed
    if (newCategory !== textSpan.dataset.category) {
      const newList = document.querySelector(`#${newCategory} .task-list`);
      newList.appendChild(currentTaskItem);
    }

    textSpan.textContent = newText;
    textSpan.dataset.category = newCategory;

    // Update calendar event
    if (currentTaskItem._calendarEvent) {
      currentTaskItem._calendarEvent.setProp(
        "title",
        `${newText} (${newCategory})`
      );
    }

    updateTaskNumbers();
    editModal.style.display = "none";
    currentTaskItem = null;
  });

  // --- MODAL CANCEL ---
  editCancelBtn.addEventListener("click", () => {
    editModal.style.display = "none";
    currentTaskItem = null;
  });
});
