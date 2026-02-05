
// js support folder directory

// ========== File Upload with Drag & Drop ==========
const dragDropBox = document.getElementById('dragDropBox');
const fileInput = document.getElementById('resumeUpload');
const fileDisplay = document.getElementById('fileDisplay');
let currentFiles = [];
let oversizedFiles = [];

// Prevent default drag behaviors
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dragDropBox.addEventListener(eventName, preventDefaults, false);
    document.body.addEventListener(eventName, preventDefaults, false);
});

// Highlight drop area
['dragenter', 'dragover'].forEach(eventName => {
    dragDropBox.addEventListener(eventName, highlight, false);
});

['dragleave', 'drop'].forEach(eventName => {
    dragDropBox.addEventListener(eventName, unhighlight, false);
});

// Handle dropped files
dragDropBox.addEventListener('drop', handleDrop, false);

// Handle click to open file dialog
dragDropBox.addEventListener('click', () => fileInput.click());

// Handle file selection
fileInput.addEventListener('change', function() {
    handleFiles(this.files);
    this.value = ''; // Reset input
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

function highlight() {
    dragDropBox.classList.add('dragover');
}

function unhighlight() {
    dragDropBox.classList.remove('dragover');
}

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    handleFiles(files);
}

function isValidFile(file) {
    const validTypes = ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    return (validTypes.includes(file.type) || /\.(pdf|docx)$/i.test(file.name)) && 
           file.size <= 1 * 1024 * 1024; // 1MB limit
}

function isValidType(file) {
    return ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']
        .includes(file.type) || /\.(pdf|docx)$/i.test(file.name);
}

function handleFiles(files) {
    if (!files || files.length === 0) return;
    
    Array.from(files).forEach(file => {
        if (isValidFile(file)) {
            if (currentFiles.length < 100) { // Limit to 100 files
                currentFiles.push(file);
            }
        } else if (isValidType(file) && file.size > 1 * 1024 * 1024) {
            oversizedFiles.push(file);
        }
    });
    
    updateFileDisplay();
    showSizeWarnings();
}

function updateFileDisplay() {
    fileDisplay.innerHTML = '';
    
    // Show valid files
    currentFiles.forEach((file, index) => {
        const fileItem = document.createElement('div');
        fileItem.className = 'file-item flex items-center justify-between bg-green-50 p-3 rounded-lg mb-2';
        fileItem.innerHTML = `
            <div class="flex items-center truncate">
                <svg class="h-5 w-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm truncate">${file.name}</span>
                <span class="text-xs text-gray-500 ml-2">(${(file.size/1024).toFixed(1)}KB)</span>
            </div>
            <button type="button" class="remove-file text-red-500 hover:text-red-700" data-index="${index}">
                ×
            </button>
        `;
        fileDisplay.appendChild(fileItem);
    });

    // Add event listeners for remove buttons
    document.querySelectorAll('.remove-file').forEach(btn => {
        btn.addEventListener('click', function() {
            const index = parseInt(this.dataset.index);
            currentFiles.splice(index, 1);
            updateFileDisplay();
        });
    });
}

function showSizeWarnings() {
    // Remove existing warnings
    const oldWarning = document.getElementById('sizeWarning');
    if (oldWarning) oldWarning.remove();

    if (oversizedFiles.length > 0) {
        const warningBox = document.createElement('div');
        warningBox.id = 'sizeWarning';
        warningBox.className = 'bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4 rounded';
        warningBox.innerHTML = `
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        ${oversizedFiles.length} file(s) exceed 1MB limit and won't be uploaded:
                        <ul class="list-disc pl-5 mt-1 text-xs">
                            ${oversizedFiles.slice(0, 3).map(f => 
                                `<li class="truncate">${f.name} (${(f.size/1024/1024).toFixed(2)}MB)</li>`
                            ).join('')}
                            ${oversizedFiles.length > 3 ? `<li>+ ${oversizedFiles.length - 3} more</li>` : ''}
                        </ul>
                    </p>
                </div>
            </div>
        `;
        
        document.querySelector('form').prepend(warningBox);
    }
}

// ========== Skills Management ==========
const skillSuggestions = [
    "JavaScript", "Python", "Java", "C++", "C#", "PHP", "Ruby",
    "React", "Angular", "Vue", "Node.js", "Django", "Laravel", "Spring",
    "HTML", "CSS", "SASS", "TypeScript",
    "SQL", "MySQL", "PostgreSQL", "MongoDB", "Redis",
    "AWS", "Azure", "Google Cloud", "Docker", "Kubernetes",
    "Git", "Jenkins", "CI/CD", "REST API", "GraphQL"
];
const skillsContainer = document.getElementById('skillsContainer');
const addSkillBtn = document.getElementById('addSkill');
const skillsInput = document.getElementById('skillsInput');
const maxSkills = 5;

// Initialize with one skill input
addSkillInput();

// Add new skill field
addSkillBtn.addEventListener('click', addSkillInput);

function addSkillInput() {
    if (skillsContainer.querySelectorAll('.skill-input').length >= maxSkills) {
        showAlert('warning', `Maximum ${maxSkills} skills allowed`);
        return;
    }

    const newField = document.createElement('div');
    newField.className = 'relative flex items-center gap-2 mt-2';
    newField.innerHTML = `
        <input type="text" name="skills[]" class="skill-input w-full p-3 border rounded-lg" placeholder="Enter a skill" required />
        <button type="button" class="remove-skill text-red-500 hover:text-red-700 text-xl">×</button>
        <div class="suggestions hidden absolute top-full left-0 w-full bg-white border border-gray-300 rounded-md shadow-md z-10 max-h-40 overflow-y-auto"></div>
    `;
    skillsContainer.appendChild(newField);

    // Setup event listeners
    const input = newField.querySelector('.skill-input');
    const suggestions = newField.querySelector('.suggestions');
    const removeBtn = newField.querySelector('.remove-skill');

    input.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        suggestions.innerHTML = '';

        if (query.length > 1) {
            const matches = skillSuggestions.filter(skill =>
                skill.toLowerCase().includes(query)
            );

            if (matches.length > 0) {
                suggestions.classList.remove('hidden');
                matches.forEach(skill => {
                    const item = document.createElement('div');
                    item.className = 'suggestion-item px-4 py-2 cursor-pointer hover:bg-blue-100';
                    item.textContent = skill;
                    suggestions.appendChild(item);
                });
            }
        } else {
            suggestions.classList.add('hidden');
        }
    });

    input.addEventListener('blur', function() {
        setTimeout(() => {
            suggestions.classList.add('hidden');
        }, 200);
    });

    suggestions.addEventListener('click', function(e) {
        if (e.target.classList.contains('suggestion-item')) {
            input.value = e.target.textContent;
            suggestions.classList.add('hidden');
        }
    });

    removeBtn.addEventListener('click', function() {
        if (skillsContainer.children.length > 1) {
            newField.remove();
        }
    });
}

// ========== Education Fields ==========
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
            option.value = field.toLowerCase().replace(/\s+/g, '-');
            option.textContent = field;
            fieldSelect.appendChild(option);
        });
    } else {
        fieldSelect.disabled = true;
        fieldSelect.innerHTML = '<option value="">Select Field</option>';
    }
});

// ========== Form Submission ==========

//  form submission handler 
document.querySelector('form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Clear previous alerts
    document.querySelectorAll('.form-alert').forEach(el => el.remove());
    
    // Validate at least one file
    if (currentFiles.length === 0) {
        showAlert('error', 'Please upload at least one valid resume file (PDF/DOCX under 1MB)');
        document.getElementById('dragDropBox').classList.add('border-red-500');
        return;
    }
    document.getElementById('dragDropBox').classList.remove('border-red-500');

    // Validate skills - NEW VALIDATION
    const skills = Array.from(document.querySelectorAll('.skill-input'))
        .map(input => input.value.trim())
        .filter(skill => skill !== '');

    if (skills.length === 0) {
        showAlert('error', 'Please add at least one required skill');
        // Highlight empty skill inputs
        document.querySelectorAll('.skill-input').forEach(input => {
            if (input.value.trim() === '') {
                input.classList.add('border-red-500');
            }
        });
        return;
    }

    // Validate education
    const educationField = document.getElementById('educationField');
    if (!educationField.disabled && educationField.value === '') {
        showAlert('error', 'Please select a field of study');
        return;
    }
    
    // Create FormData - UPDATED TO HANDLE SKILLS PROPERLY
    const formData = new FormData(this);
    
    // Clear and rebuild skills array
    formData.delete('skills[]');
    skills.forEach(skill => {
        formData.append('skills[]', skill);
    });

    // Only append valid files
    currentFiles.forEach(file => {
        formData.append('resumes[]', file);
    });

    try {
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Processing ${currentFiles.length} resume(s)...
        `;

        const response = await fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });

        const data = await response.json();
        
        if (!response.ok) throw new Error(data.message || 'Upload failed');
        
        // Success handling
        showAlert('success', `Processing ${currentFiles.length} resume(s). You'll be redirected shortly...`);
        
        // Reset form if not redirecting immediately
        if (!data.redirect) {
            currentFiles = [];
            oversizedFiles = [];
            updateFileDisplay();
            document.getElementById('resumeUpload').value = '';
        }

        // Redirect if specified
        if (data.redirect) {
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 2000);
        }

    } catch (error) {
        console.error('Error:', error);
        showAlert('error', error.message || 'An error occurred during submission');
    } finally {
        const submitBtn = document.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Start Recruitment Process';
        }
    }
});

// ========== form End ========== //

function showAlert(type, message) {
    // Remove existing alerts
    const existingAlert = document.querySelector('.form-alert');
    if (existingAlert) existingAlert.remove();
    
    // Create alert element
    const alertDiv = document.createElement('div');
    alertDiv.className = `form-alert fixed top-4 right-4 p-4 rounded-md shadow-md z-50 ${
        type === 'success' ? 'bg-green-100 text-green-800' : 
        type === 'error' ? 'bg-red-100 text-red-800' :
        'bg-yellow-100 text-yellow-800'
    }`;
    alertDiv.innerHTML = `
        <div class="flex items-center">
            <svg class="h-6 w-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${
                    type === 'success' ? 
                    'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"' : 
                    type === 'error' ?
                    'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' :
                    'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'
                }"/>
            </svg>
            <span>${message}</span>
        </div>
    `;
    
    // Add to body
    document.body.appendChild(alertDiv);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Initialize education fields on load
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('educationLevel').dispatchEvent(new Event('change'));
});


  
