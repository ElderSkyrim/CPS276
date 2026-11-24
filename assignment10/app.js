/*
  Assignment 10 — CPS276 Gradebook on the page
  Chapter 12: DOM, events, forms, JSON

  Fill in the functions and event listeners.
  Show results on the page. Do not use console.log, Fetch, or PHP.
*/

const students = [
  { name: "Ava Chen", email: "  Ava.Chen@WCCNet.edu ", score: 94 },
  { name: "Ben Ortiz", email: "BEN.ORTIZ@wccnet.edu", score: 81 },
  { name: "Cara Singh", email: "  cara.singh@WCCNET.EDU", score: 73 },
  { name: "Drew Patel", email: " drew.patel@wccnet.edu ", score: 66 },
  { name: "Elena Brooks", email: "ELENA.BROOKS@WCCNet.edu", score: 88 }
];

const studentForm = document.querySelector("#studentForm");
const nameInput = document.querySelector("#nameInput");
const emailInput = document.querySelector("#emailInput");
const scoreInput = document.querySelector("#scoreInput");
const formError = document.querySelector("#formError");
const filterSelect = document.querySelector("#filterSelect");
const studentTableBody = document.querySelector("#studentTableBody");
const averageDisplay = document.querySelector("#averageDisplay");
const passedDisplay = document.querySelector("#passedDisplay");
const failedDisplay = document.querySelector("#failedDisplay");
const jsonPreview = document.querySelector("#jsonPreview");

function cleanEmail(rawEmail) {
  return rawEmail.trim().toLowerCase();
}

function letterGrade(score) {
  if (score >= 90) {
    return "A";
  }

  if (score >= 80) {
    return "B";
  }

  if (score >= 70) {
    return "C";
  }

  return "F";
}

function statusLabel(score) {
  if (score >= 70) {
    return "pass";
  }

  return "fail";
}

function classAverage(list) {
  const total = list.reduce((sum, student) => sum + student.score, 0);
  return total / list.length;
}

function getFilteredStudents(list, filterValue) {
  if (filterValue === "pass") {
    return list.filter(student => student.score >= 70);
  }

  if (filterValue === "fail") {
    return list.filter(student => student.score < 70);
  }

  return list;
}

function addStudentRow(student) {
  const row = document.createElement("tr");

  const nameCell = document.createElement("td");
  nameCell.textContent = student.name;

  const emailCell = document.createElement("td");
  emailCell.textContent = cleanEmail(student.email);

  const scoreCell = document.createElement("td");
  scoreCell.textContent = student.score;

  const gradeCell = document.createElement("td");
  const gradeBadge = document.createElement("span");

  const grade = letterGrade(student.score);
  gradeBadge.textContent = grade;

  if (grade === "A") {
    gradeBadge.className = "badge text-bg-success";
  } else if (grade === "B") {
    gradeBadge.className = "badge text-bg-primary";
  } else if (grade === "C") {
    gradeBadge.className = "badge text-bg-warning";
  } else {
    gradeBadge.className = "badge text-bg-danger";
  }

  gradeCell.append(gradeBadge);

  const statusCell = document.createElement("td");
  const statusBadge = document.createElement("span");

  const status = statusLabel(student.score);
  statusBadge.textContent = status;

  if (status === "pass") {
    statusBadge.className = "badge text-bg-success";
  } else {
    statusBadge.className = "badge text-bg-danger";
  }

  statusCell.append(statusBadge);

  row.append(
    nameCell,
    emailCell,
    scoreCell,
    gradeCell,
    statusCell
  );

  studentTableBody.append(row);
}

function updateSummary(list) {
  averageDisplay.textContent = classAverage(list).toFixed(1);

  const passedCount = list.filter(
    student => student.score >= 70
  ).length;

  const failedCount = list.filter(
    student => student.score < 70
  ).length;

  passedDisplay.textContent = passedCount;
  failedDisplay.textContent = failedCount;
}

function updateJson(list) {
  jsonPreview.textContent = JSON.stringify(list, null, 2);
}

function renderGradebook() {
  studentTableBody.textContent = "";

  const filteredStudents = getFilteredStudents(
    students,
    filterSelect.value
  );

  filteredStudents.forEach(student => {
    addStudentRow(student);
  });

  updateSummary(students);
  updateJson(students);
}

studentForm.addEventListener("submit", (event) => {
  event.preventDefault();

  formError.textContent = "";

  const name = nameInput.value.trim();
  const email = emailInput.value.trim();
  const score = Number(scoreInput.value);

  if (name === "") {
    formError.textContent = "Please enter a name.";
    return;
  }

  if (email === "" || !email.includes("@")) {
    formError.textContent =
      "Please enter an email that includes @.";
    return;
  }

  if (
    Number.isNaN(score) ||
    score < 0 ||
    score > 100
  ) {
    formError.textContent =
      "Please enter a score from 0 to 100.";
    return;
  }

  students.push({
    name: name,
    email: email,
    score: score
  });

  nameInput.value = "";
  emailInput.value = "";
  scoreInput.value = "";

  renderGradebook();
});

filterSelect.addEventListener("change", () => {
  renderGradebook();
});

renderGradebook();
