// Drag & Drop File Upload
const dragDropBox = document.getElementById('dragDropBox');
const fileInput = document.getElementById('resumeUpload');

dragDropBox.addEventListener('click', () => fileInput.click());
dragDropBox.addEventListener('dragover', (e) => {
    e.preventDefault();
    dragDropBox.classList.add('dragover');
});
dragDropBox.addEventListener('dragleave', () => dragDropBox.classList.remove('dragover'));
dragDropBox.addEventListener('drop', (e) => {
    e.preventDefault();
    dragDropBox.classList.remove('dragover');
    fileInput.files = e.dataTransfer.files;
})

// // Add Skill

const skillSuggestions = ["JavaScript", "Python", "Java", "C++", "React", "Node.js", "Django", "Laravel", "SQL", "AWS"];
const skillsContainer = document.getElementById("skillsContainer");
const addSkillBtn = document.getElementById("addSkill");

function addSkillInput() {
  const count = skillsContainer.querySelectorAll(".skill-input").length;
  if (count >= 5) return;

  const wrapper = document.createElement("div");
  wrapper.className = "relative flex items-center gap-2";
  wrapper.innerHTML = `
    <input type="text" class="skill-input w-full p-3 border rounded-lg" placeholder="Enter a skill" />
    <button type="button" class="remove-skill text-red-500 hover:text-red-700 text-xl">×</button>
    <ul class="suggestions hidden absolute top-full left-0 w-full"></ul>
  `;
  skillsContainer.appendChild(wrapper);
}

addSkillBtn.addEventListener("click", () => {
  addSkillInput();
});

skillsContainer.addEventListener("click", (e) => {
  if (e.target.classList.contains("remove-skill")) {
    const field = e.target.closest(".relative");
    field.remove();
  }
});

document.addEventListener("input", (e) => {
  if (e.target.classList.contains("skill-input")) {
    const input = e.target;
    const suggestionBox = input.nextElementSibling?.tagName === "UL" ? input.nextElementSibling : input.parentElement.querySelector("ul");
    const value = input.value.toLowerCase();
    const matches = skillSuggestions.filter(skill => skill.toLowerCase().startsWith(value));
    if (matches.length > 0 && value !== "") {
      suggestionBox.innerHTML = matches.map(skill => `<li class="suggestion-item">${skill}</li>`).join("");
      suggestionBox.classList.remove("hidden");
    } else {
      suggestionBox.classList.add("hidden");
    }
  }
});

document.addEventListener("click", (e) => {
  if (e.target.classList.contains("suggestion-item")) {
    const input = e.target.closest(".relative").querySelector(".skill-input");
    input.value = e.target.textContent;
    e.target.parentElement.classList.add("hidden");
  }
});
  



// Education Fields
const educationFields = {
    "bachelors": ["Computer Science", "Mechanical Engineering", "Psychology", "Business Administration"],
    "masters": ["Data Science", "Marketing", "Biomedical Engineering", "Finance"],
    "phd": ["Artificial Intelligence", "Astrophysics", "Neuroscience", "Philosophy"]
};

document.getElementById('educationLevel').addEventListener('change', (e) => {
    const selectedLevel = e.target.value;
    const fieldSelect = document.getElementById('educationField');
    if (educationFields[selectedLevel]) {
        fieldSelect.disabled = false;
        fieldSelect.innerHTML = '<option value="">Select Field</option>';
        educationFields[selectedLevel].forEach(field => {
            const option = document.createElement('option');
            option.value = field;
            option.textContent = field;
            fieldSelect.appendChild(option);
        });
    } else {
        fieldSelect.disabled = true;
        fieldSelect.innerHTML = '<option value="">Select Field</option>';
    }
});

// Add Manual Time Slot
document.getElementById('addTimeSlot').addEventListener('click', () => {
    const slotDiv = document.createElement('div');
    slotDiv.className = 'flex gap-3 items-center';
    slotDiv.innerHTML = `
        <input type="text" class="flex-1 p-3 border rounded-lg" placeholder="e.g., 10:00 AM - 11:00 AM">
        <button class="remove-slot text-red-500">✕</button>
    `;
    slotDiv.querySelector('.remove-slot').addEventListener('click', () => slotDiv.remove());
    document.getElementById('timeSlotsContainer').appendChild(slotDiv);
});
// Get modal elements
var modal = document.getElementById("authModal");
var loginBtn = document.getElementById("loginBtn");
var signupBtn = document.getElementById("signupBtn");
var closeModal = document.getElementById("closeModal");
var formContainer = document.getElementById("formContainer");
var iframe = document.getElementById("formIframe");

// Show modal on page load
window.onload = function () {
  modal.style.display = "flex"; // Show the modal
};

// Close the modal when the close button is clicked
closeModal.onclick = function () {
  modal.style.display = "none";
  formContainer.style.display = "none"; // Hide the iframe
  iframe.src = ""; // Stop loading the page when modal is closed
};

// Load the login page in the iframe when the Login button is clicked
loginBtn.onclick = function () {
  formContainer.style.display = "block"; // Show iframe container
  iframe.src = "login.html"; // Link to your login page
  document.getElementById("modalForm").style.display = "none"; // Hide the buttons
};

// Load the signup page in the iframe when the Sign Up button is clicked
signupBtn.onclick = function () {
  formContainer.style.display = "block"; // Show iframe container
  iframe.src = "signup.html"; // Link to your signup page
  document.getElementById("modalForm").style.display = "none"; // Hide the buttons
};
