<?php
session_start();

if (!isset($_SESSION['student'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="dashboard">

        <div class="dashboard-header">
            <div class="user-info">
                <h2>
                    Welcome,
                    <?php echo htmlspecialchars($_SESSION['student']); ?> 👋
                </h2>
                <p>Course Registration Portal</p>
            </div>

            <form action="logout.php" method="POST">
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>

        <div class="registration-container">

            <h2>Course Registration</h2>
            <p class="subtitle">Select your courses carefully</p>

            <!-- Tabs -->
            <div class="semester-tabs">
                <button class="tab active" onclick="switchSemester('rain', this)">
                    Rain Semester
                </button>

                <button class="tab" onclick="switchSemester('harmattan', this)">
                    Harmattan Semester
                </button>
            </div>

            <!-- Rain Semester -->
            <div class="semester-content active" id="rainSemester">

                <div class="course-grid" id="rainCourses"></div>

                <div class="summary">
                    <div class="summary-row">
                        <span>Selected Courses:</span>
                        <span id="rainCount">0</span>
                    </div>

                    <div class="summary-row">
                        <span>Total Units:</span>
                        <span id="rainUnits">0</span>
                    </div>
                </div>

                <button class="btn btn-submit"
                    onclick="submitRegistration('rain')">
                    Submit Registration
                </button>

            </div>

            <!-- Harmattan Semester -->
            <div class="semester-content" id="harmattanSemester">

                <div class="course-grid" id="harmattanCourses"></div>

                <div class="summary">
                    <div class="summary-row">
                        <span>Selected Courses:</span>
                        <span id="harmattanCount">0</span>
                    </div>

                    <div class="summary-row">
                        <span>Total Units:</span>
                        <span id="harmattanUnits">0</span>
                    </div>
                </div>

                <button class="btn btn-submit"
                    onclick="submitRegistration('harmattan')">
                    Submit Registration
                </button>

            </div>

        </div>
    </div>

    <!-- ================= JS ================= -->

    <script>
        const selectedCourses = {
            rain: new Set(),
            harmattan: new Set()
        };

        const courses = {

            rain: [{
                    code: 'CSC 402',
                    title: 'Data Communication and Networking',
                    units: 2
                },
                {
                    code: 'CSC 404',
                    title: 'Management Information System',
                    units: 2
                },
                {
                    code: 'CSC 406',
                    title: 'Analysis of Algorithms',
                    units: 2
                },
                {
                    code: 'CSC 408',
                    title: 'Human Computer Interface',
                    units: 2
                },
                {
                    code: 'CSC 410',
                    title: 'Numerical Methods II',
                    units: 2
                },
                {
                    code: 'CSC 412',
                    title: 'Queuing Systems',
                    units: 2
                },
                {
                    code: 'CSC 414',
                    title: 'Computer System Performance Evaluation',
                    units: 2
                },
                {
                    code: 'CSC 420',
                    title: 'Data Mining And Data Warehousing',
                    units: 2
                }
            ],

            harmattan: [{
                    code: 'CSC 401',
                    title: 'Organisation of Programming Language',
                    units: 3
                },
                {
                    code: 'CSC 403',
                    title: 'Software Engineering',
                    units: 2
                },
                {
                    code: 'CSC 405',
                    title: 'Computer Graphics',
                    units: 2
                },
                {
                    code: 'CSC 407',
                    title: 'Database Design And Management II',
                    units: 2
                },
                {
                    code: 'CSC 409',
                    title: 'Artificial Intelligence',
                    units: 2
                },
                {
                    code: 'CSC 411',
                    title: 'System Modelling And Simulation',
                    units: 2
                },
                {
                    code: 'CSC 413',
                    title: 'Distributed Systems',
                    units: 2
                },
                {
                    code: 'CSC 499',
                    title: 'Project',
                    units: 6
                }
            ]
        };

        function renderCourses(semester) {

            const container = document.getElementById(`${semester}Courses`);

            if (!container || !courses[semester]) return;

            container.innerHTML = courses[semester].map(course => `
<div class="course-card"
onclick="toggleCourse('${semester}','${course.code}')">

<div class="checkmark">✓</div>
<div class="course-code">${course.code}</div>
<div class="course-title">${course.title}</div>
<div class="course-units">${course.units} Units</div>

</div>
`).join('');

        }

        function toggleCourse(semester, code) {

            if (!selectedCourses[semester]) return;

            if (selectedCourses[semester].has(code)) {
                selectedCourses[semester].delete(code);
            } else {
                selectedCourses[semester].add(code);
            }

            updateUI(semester);
        }

        function updateUI(semester) {

            document.querySelectorAll(`#${semester}Courses .course-card`)
                .forEach(card => {
                    const code = card.querySelector('.course-code').textContent;
                    card.classList.toggle(
                        'selected',
                        selectedCourses[semester].has(code)
                    );
                });

            document.getElementById(`${semester}Count`).textContent =
                selectedCourses[semester].size;

            const units = Array.from(selectedCourses[semester]).reduce((sum, code) => {
                const course = courses[semester].find(c => c.code === code);
                return sum + (course ? course.units : 0);
            }, 0);

            document.getElementById(`${semester}Units`).textContent = units;

        }

        function switchSemester(semester, btn) {

            document.querySelectorAll('.tab')
                .forEach(t => t.classList.remove('active'));

            document.querySelectorAll('.semester-content')
                .forEach(c => c.classList.remove('active'));

            if (btn) btn.classList.add('active');

            document.getElementById(`${semester}Semester`).classList.add('active');

        }

        function submitRegistration(semester) {

            const list = Array.from(selectedCourses[semester]);

            if (!list.length) {
                alert("Please select at least one course.");
                return;
            }

            const totalUnits = list.reduce((sum, code) => {
                const course = courses[semester].find(c => c.code === code);
                return sum + (course ? course.units : 0);
            }, 0);

            alert(
                "Registration Successful\n\n" +
                "Semester: " + semester.toUpperCase() + "\n" +
                "Courses: " + list.join(", ") + "\n" +
                "Total Units: " + totalUnits
            );

        }

        renderCourses('rain');
        renderCourses('harmattan');
    </script>

</body>

</html>