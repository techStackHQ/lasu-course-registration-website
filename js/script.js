// Store current user data
let currentUser = null;
let availableCourses = { rain: [], harmattan: [] };
let selectedCourses = { rain: [], harmattan: [] };

// Toggle between login and signup forms
function toggleForm(formType) {
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');
    
    if (formType === 'signup') {
        loginForm.classList.remove('active');
        signupForm.classList.add('active');
    } else {
        signupForm.classList.remove('active');
        loginForm.classList.add('active');
    }
    
    // Clear alerts
    hideAlert('loginError');
    hideAlert('signupError');
    hideAlert('signupSuccess');
}

// Handle signup
async function handleSignup(event) {
    event.preventDefault();
    
    const name = document.getElementById('signupName').value;
    const matric = document.getElementById('signupMatric').value;
    const email = document.getElementById('signupEmail').value;
    const level = document.getElementById('signupLevel').value;
    const password = document.getElementById('signupPassword').value;
    const confirmPassword = document.getElementById('signupConfirmPassword').value;
    
    hideAlert('signupError');
    hideAlert('signupSuccess');
    
    try {
        const response = await fetch('signup.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                name, matric, email, level, password, confirmPassword
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('signupSuccess', data.message);
            event.target.reset();
            setTimeout(() => toggleForm('login'), 2000);
        } else {
            showAlert('signupError', data.message);
        }
    } catch (error) {
        showAlert('signupError', 'An error occurred. Please try again.');
        console.error('Signup error:', error);
    }
}

// Handle login
async function handleLogin(event) {
    event.preventDefault();
    
    const matric = document.getElementById('loginMatric').value;
    const password = document.getElementById('loginPassword').value;
    
    hideAlert('loginError');
    
    try {
        const response = await fetch('login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ matric, password })
        });
        
        const data = await response.json();
        
        if (data.success) {
            currentUser = data.student;
            showDashboard();
            loadCourses();
        } else {
            showAlert('loginError', data.message);
        }
    } catch (error) {
        showAlert('loginError', 'An error occurred. Please try again.');
        console.error('Login error:', error);
    }
}

// Show dashboard
function showDashboard() {
    document.getElementById('landingPage').classList.remove('active');
    document.getElementById('dashboardPage').classList.add('active');
    
    document.getElementById('userName').textContent = `Welcome, ${currentUser.name}`;
    document.getElementById('userDetails').textContent = `${currentUser.matric} | ${currentUser.level} Level`;
}

// Load courses
async function loadCourses() {
    try {
        const response = await fetch('courses.php');
        const data = await response.json();
        
        if (data.success) {
            availableCourses = data.courses;
            selectedCourses = {
                rain: data.registered.rain || [],
                harmattan: data.registered.harmattan || []
            };
            
            displayCourses('rain');
            displayCourses('harmattan');
        } else {
            alert(data.message || 'Failed to load courses');
        }
    } catch (error) {
        console.error('Error loading courses:', error);
        alert('Failed to load courses. Please refresh the page.');
    }
}

// Display courses for a semester
function displayCourses(semester) {
    const container = document.getElementById(`${semester}Courses`);
    const courses = availableCourses[semester];
    
    container.innerHTML = '';
    
    if (!courses || courses.length === 0) {
        container.innerHTML = '<p style="text-align: center; color: white; padding: 20px;">No courses available for this semester.</p>';
        updateSummary(semester);
        return;
    }
    
    courses.forEach(course => {
        const isSelected = selectedCourses[semester].includes(course.id);
        
        const card = document.createElement('div');
        card.className = `course-card ${isSelected ? 'selected' : ''}`;
        card.onclick = () => toggleCourse(semester, course.id);
        
        card.innerHTML = `
            <div class="checkmark">✓</div>
            <div class="course-code">${course.code}</div>
            <div class="course-title">${course.title}</div>
            <div class="course-units">${course.units} Units</div>
        `;
        
        container.appendChild(card);
    });
    
    updateSummary(semester);
}

// Toggle course selection
function toggleCourse(semester, courseId) {
    const index = selectedCourses[semester].indexOf(courseId);
    
    if (index > -1) {
        selectedCourses[semester].splice(index, 1);
    } else {
        selectedCourses[semester].push(courseId);
    }
    
    displayCourses(semester);
}

// Update summary
function updateSummary(semester) {
    const selected = selectedCourses[semester];
    const courses = availableCourses[semester];
    
    const totalUnits = selected.reduce((sum, id) => {
        const course = courses.find(c => c.id === id);
        return sum + (course ? course.units : 0);
    }, 0);
    
    document.getElementById(`${semester}Count`).textContent = selected.length;
    document.getElementById(`${semester}Units`).textContent = totalUnits;
}

// Switch semester tab
function switchSemester(semester) {
    // Update tabs
    document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
    event.target.classList.add('active');
    
    // Update content
    document.querySelectorAll('.semester-content').forEach(content => {
        content.classList.remove('active');
    });
    document.getElementById(`${semester}Semester`).classList.add('active');
}

// Submit registration
async function submitRegistration(semester) {
    const courses = selectedCourses[semester];
    
    if (courses.length === 0) {
        alert('Please select at least one course');
        return;
    }
    
    // Calculate total units
    const totalUnits = courses.reduce((sum, id) => {
        const course = availableCourses[semester].find(c => c.id === id);
        return sum + (course ? course.units : 0);
    }, 0);
    
    // Validate unit limits
    if (totalUnits < 15) {
        if (!confirm(`You are registering ${totalUnits} units which is below the minimum of 15 units. Do you want to continue?`)) {
            return;
        }
    }
    
    if (totalUnits > 24) {
        alert('You cannot register more than 24 units per semester');
        return;
    }
    
    try {
        const response = await fetch('register.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                semester,
                courses
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(`${data.message}\nCourses: ${data.total_courses}\nTotal Units: ${data.total_units}`);
        } else {
            alert(data.message);
        }
    } catch (error) {
        alert('An error occurred. Please try again.');
        console.error('Registration error:', error);
    }
}

// Logout
async function logout() {
    try {
        const response = await fetch('logout.php', {
            method: 'POST'
        });
        
        const data = await response.json();
        
        if (data.success) {
            currentUser = null;
            selectedCourses = { rain: [], harmattan: [] };
            availableCourses = { rain: [], harmattan: [] };
            
            document.getElementById('dashboardPage').classList.remove('active');
            document.getElementById('landingPage').classList.add('active');
            
            // Reset forms
            document.getElementById('loginMatric').value = '';
            document.getElementById('loginPassword').value = '';
            
            hideAlert('loginError');
        }
    } catch (error) {
        console.error('Logout error:', error);
        // Force logout on client side even if server request fails
        window.location.reload();
    }
}

// Show alert
function showAlert(elementId, message) {
    const alert = document.getElementById(elementId);
    alert.textContent = message;
    alert.classList.add('show');
}

// Hide alert
function hideAlert(elementId) {
    const alert = document.getElementById(elementId);
    alert.classList.remove('show');
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('LASU Registration Portal initialized');
});