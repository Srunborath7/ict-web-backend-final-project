<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard | ICT Center</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap 5 & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />

  <!-- Custom Theme CSS -->
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="dashboard-layout">
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar">
      <div class="sidebar-header">
        <a href="dashboard.html" class="sidebar-brand">
          <div class="brand-logo-box" style="width: 38px; height: 38px; font-size: 1.15rem;">
            <i class="bi bi-cpu-fill"></i>
          </div>
          <span>ICT Center</span>
        </a>
        <button id="sidebarCloseBtn" class="btn btn-sm text-white d-lg-none" aria-label="Close sidebar">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <nav class="sidebar-nav">
        <div class="sidebar-section-label">Main Menu</div>
        <a href="#overview" class="sidebar-link active">
          <i class="bi bi-grid-1x2-fill"></i>
          <span>Dashboard</span>
        </a>
        <a href="#registrations" class="sidebar-link">
          <i class="bi bi-people-fill"></i>
          <span>Students</span>
        </a>
        <a href="#courses" class="sidebar-link">
          <i class="bi bi-journal-code"></i>
          <span>Courses</span>
        </a>
        <a href="#analytics" class="sidebar-link">
          <i class="bi bi-bar-chart-line-fill"></i>
          <span>Analytics</span>
        </a>

        <div class="sidebar-section-label">Pages</div>
        <a href="login.html" class="sidebar-link">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Login UI</span>
        </a>
        <a href="register.html" class="sidebar-link">
          <i class="bi bi-person-plus-fill"></i>
          <span>Register UI</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <a href="login.html" class="sidebar-link mb-0">
          <i class="bi bi-box-arrow-left"></i>
          <span>Sign Out</span>
        </a>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Topbar -->
      <header class="topbar">
        <div class="d-flex align-items-center gap-3 flex-grow-1">
          <button id="sidebarToggleBtn" class="icon-btn d-lg-none" aria-label="Open sidebar">
            <i class="bi bi-list fs-5"></i>
          </button>

          <div class="position-relative topbar-search d-none d-sm-block">
            <i class="bi bi-search search-icon"></i>
            <input
              type="text"
              id="tableSearch"
              class="form-control"
              placeholder="Search students, courses..."
            />
          </div>
        </div>

        <div class="d-flex align-items-center gap-2 gap-md-3">
          <!-- Notifications -->
          <div class="dropdown">
            <button
              class="icon-btn position-relative"
              type="button"
              data-bs-toggle="dropdown"
              aria-expanded="false"
              aria-label="Notifications"
            >
              <i class="bi bi-bell"></i>
              <span
                class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"
              ></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="width: 280px;">
              <li class="px-2 py-1 fw-bold small text-muted">Notifications</li>
              <li><hr class="dropdown-divider" /></li>
              <li>
                <a class="dropdown-item rounded-2 py-2 small" href="#">
                  <div class="fw-semibold">New student enrolled</div>
                  <div class="text-muted">Web Backend Bootcamp &bull; 5m ago</div>
                </a>
              </li>
              <li>
                <a class="dropdown-item rounded-2 py-2 small" href="#">
                  <div class="fw-semibold">Monthly report ready</div>
                  <div class="text-muted">December summary &bull; 1h ago</div>
                </a>
              </li>
            </ul>
          </div>

          <!-- User Profile -->
          <div class="dropdown">
            <button
              class="btn d-flex align-items-center gap-2 border-0 p-1 rounded-3"
              type="button"
              data-bs-toggle="dropdown"
              aria-expanded="false"
            >
              <div class="avatar-circle">AD</div>
              <div class="text-start d-none d-md-block">
                <div class="fw-semibold small lh-sm">Admin User</div>
                <div class="text-muted" style="font-size: 0.74rem;">Coordinator</div>
              </div>
              <i class="bi bi-chevron-down small text-muted d-none d-md-inline"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
              <li>
                <a class="dropdown-item rounded-2 small" href="login.html">
                  <i class="bi bi-box-arrow-in-right me-2 text-brand"></i>Login Page
                </a>
              </li>
              <li>
                <a class="dropdown-item rounded-2 small" href="register.html">
                  <i class="bi bi-person-plus me-2 text-brand"></i>Register Page
                </a>
              </li>
              <li><hr class="dropdown-divider" /></li>
              <li>
                <a class="dropdown-item rounded-2 small text-danger" href="login.html">
                  <i class="bi bi-box-arrow-left me-2"></i>Sign Out
                </a>
              </li>
            </ul>
          </div>
        </div>
      </header>

      <!-- Dashboard Body -->
      <main class="content-body">
        <!-- Page Header -->
        <div id="overview" class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
          <div>
            <h4 class="fw-bold mb-1">Dashboard Overview</h4>
            <p class="text-muted mb-0 small">Welcome back! Here is a summary of ICT Center activity.</p>
          </div>
          <div class="d-flex gap-2">
            <a href="login.html" class="btn btn-outline-brand btn-sm d-flex align-items-center gap-1 px-3">
              <i class="bi bi-box-arrow-in-right"></i>
              <span>Auth UI</span>
            </a>
            <button
              type="button"
              class="btn btn-brand btn-sm d-flex align-items-center gap-1 px-3"
              data-bs-toggle="modal"
              data-bs-target="#addStudentModal"
            >
              <i class="bi bi-plus-lg"></i>
              <span>Add Student</span>
            </button>
          </div>
        </div>

        <!-- KPI Stat Cards -->
        <div class="row g-3 g-lg-4 mb-4">
          <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-card stat-card p-3 p-lg-4 h-100">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <span class="text-muted small fw-semibold">Total Students</span>
                  <h3 class="fw-bold mt-2 mb-1" id="totalStudentsCount">1,248</h3>
                  <span class="badge badge-soft-success rounded-pill px-2 py-1 small">
                    <i class="bi bi-arrow-up-short"></i>+12.5% this month
                  </span>
                </div>
                <div class="stat-icon stat-icon-brand">
                  <i class="bi bi-people-fill"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-card stat-card p-3 p-lg-4 h-100">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <span class="text-muted small fw-semibold">Active Courses</span>
                  <h3 class="fw-bold mt-2 mb-1">24</h3>
                  <span class="badge badge-soft-brand rounded-pill px-2 py-1 small">
                    6 tracks running
                  </span>
                </div>
                <div class="stat-icon stat-icon-sky">
                  <i class="bi bi-laptop"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-card stat-card p-3 p-lg-4 h-100">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <span class="text-muted small fw-semibold">Attendance Rate</span>
                  <h3 class="fw-bold mt-2 mb-1">94.2%</h3>
                  <span class="badge badge-soft-success rounded-pill px-2 py-1 small">
                    <i class="bi bi-arrow-up-short"></i>+2.1% vs last week
                  </span>
                </div>
                <div class="stat-icon stat-icon-emerald">
                  <i class="bi bi-check2-circle"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-card stat-card p-3 p-lg-4 h-100">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <span class="text-muted small fw-semibold">Pending Requests</span>
                  <h3 class="fw-bold mt-2 mb-1">18</h3>
                  <span class="badge badge-soft-warning rounded-pill px-2 py-1 small">
                    Needs review
                  </span>
                </div>
                <div class="stat-icon stat-icon-amber">
                  <i class="bi bi-hourglass-split"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Analytics & Course Progress -->
        <div id="analytics" class="row g-3 g-lg-4 mb-4">
          <div class="col-lg-8">
            <div class="dash-card p-3 p-lg-4 h-100">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                  <h6 class="fw-bold mb-1">Monthly Enrollment Overview</h6>
                  <small class="text-muted">Student registrations across 2026</small>
                </div>
                <span class="badge badge-soft-brand px-3 py-2 rounded-pill">2026</span>
              </div>

              <div class="mini-bar-chart">
                <div class="bar-col">
                  <div class="bar-track"><div class="bar-fill" style="height: 54%;"></div></div>
                  <span class="bar-label">May</span>
                </div>
                <div class="bar-col">
                  <div class="bar-track"><div class="bar-fill" style="height: 68%;"></div></div>
                  <span class="bar-label">Jun</span>
                </div>
                <div class="bar-col">
                  <div class="bar-track"><div class="bar-fill" style="height: 61%;"></div></div>
                  <span class="bar-label">Jul</span>
                </div>
                <div class="bar-col">
                  <div class="bar-track"><div class="bar-fill" style="height: 78%;"></div></div>
                  <span class="bar-label">Aug</span>
                </div>
                <div class="bar-col">
                  <div class="bar-track"><div class="bar-fill" style="height: 72%;"></div></div>
                  <span class="bar-label">Sep</span>
                </div>
                <div class="bar-col">
                  <div class="bar-track"><div class="bar-fill" style="height: 85%;"></div></div>
                  <span class="bar-label">Oct</span>
                </div>
                <div class="bar-col">
                  <div class="bar-track"><div class="bar-fill" style="height: 79%;"></div></div>
                  <span class="bar-label">Nov</span>
                </div>
                <div class="bar-col">
                  <div class="bar-track"><div class="bar-fill" style="height: 94%;"></div></div>
                  <span class="bar-label">Dec</span>
                </div>
              </div>
            </div>
          </div>

          <div id="courses" class="col-lg-4">
            <div class="dash-card p-3 p-lg-4 h-100">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Popular Tracks</h6>
                <a href="#registrations" class="small fw-semibold">View all</a>
              </div>

              <div class="mb-3">
                <div class="d-flex justify-content-between small fw-semibold mb-1">
                  <span>Web Backend Development</span>
                  <span class="text-brand">86%</span>
                </div>
                <div class="progress" style="height: 8px;">
                  <div class="progress-bar bg-brand" style="width: 86%;"></div>
                </div>
              </div>

              <div class="mb-3">
                <div class="d-flex justify-content-between small fw-semibold mb-1">
                  <span>Python Programming</span>
                  <span class="text-brand">74%</span>
                </div>
                <div class="progress" style="height: 8px;">
                  <div class="progress-bar bg-brand" style="width: 74%;"></div>
                </div>
              </div>

              <div class="mb-3">
                <div class="d-flex justify-content-between small fw-semibold mb-1">
                  <span>UI/UX &amp; Bootstrap Design</span>
                  <span class="text-brand">92%</span>
                </div>
                <div class="progress" style="height: 8px;">
                  <div class="progress-bar bg-brand" style="width: 92%;"></div>
                </div>
              </div>

              <div>
                <div class="d-flex justify-content-between small fw-semibold mb-1">
                  <span>Database &amp; Networking</span>
                  <span class="text-brand">65%</span>
                </div>
                <div class="progress" style="height: 8px;">
                  <div class="progress-bar bg-brand" style="width: 65%;"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Registrations Table -->
        <div id="registrations" class="dash-card overflow-hidden">
          <div class="p-3 p-lg-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 border-bottom">
            <div>
              <h6 class="fw-bold mb-0">Recent Registrations</h6>
              <small class="text-muted">Latest students enrolled in ICT Center programs</small>
            </div>
            <div class="d-flex gap-2">
              <select id="statusFilter" class="form-select form-select-sm" style="width: auto;">
                <option value="all" selected>All Status</option>
                <option value="Active">Active</option>
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
              </select>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-modern mb-0">
              <thead>
                <tr>
                  <th>Student</th>
                  <th>Course</th>
                  <th>Schedule</th>
                  <th>Status</th>
                  <th class="text-end">Action</th>
                </tr>
              </thead>
              <tbody id="studentTableBody">
                <tr data-status="Active">
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div class="avatar-circle" style="width: 34px; height: 34px; font-size: 0.78rem;">SD</div>
                      <div>
                        <div class="fw-semibold">Sokha Dara</div>
                        <div class="text-muted small">sokha.dara@ictcenter.edu</div>
                      </div>
                    </div>
                  </td>
                  <td>Web Backend</td>
                  <td>Mon - Fri (Evening)</td>
                  <td><span class="badge badge-soft-success rounded-pill px-3 py-1">Active</span></td>
                  <td class="text-end">
                    <button class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></button>
                  </td>
                </tr>
                <tr data-status="Pending">
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div class="avatar-circle bg-info" style="width: 34px; height: 34px; font-size: 0.78rem;">VN</div>
                      <div>
                        <div class="fw-semibold">Vanna Nita</div>
                        <div class="text-muted small">vanna.nita@ictcenter.edu</div>
                      </div>
                    </div>
                  </td>
                  <td>Python Programming</td>
                  <td>Weekend</td>
                  <td><span class="badge badge-soft-warning rounded-pill px-3 py-1">Pending</span></td>
                  <td class="text-end">
                    <button class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></button>
                  </td>
                </tr>
                <tr data-status="Completed">
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div class="avatar-circle bg-success" style="width: 34px; height: 34px; font-size: 0.78rem;">KR</div>
                      <div>
                        <div class="fw-semibold">Kosal Rith</div>
                        <div class="text-muted small">kosal.rith@ictcenter.edu</div>
                      </div>
                    </div>
                  </td>
                  <td>Bootstrap &amp; UI</td>
                  <td>Mon - Fri (Morning)</td>
                  <td><span class="badge badge-soft-brand rounded-pill px-3 py-1">Completed</span></td>
                  <td class="text-end">
                    <button class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></button>
                  </td>
                </tr>
                <tr data-status="Active">
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div class="avatar-circle bg-secondary" style="width: 34px; height: 34px; font-size: 0.78rem;">MP</div>
                      <div>
                        <div class="fw-semibold">Malis Pich</div>
                        <div class="text-muted small">malis.pich@ictcenter.edu</div>
                      </div>
                    </div>
                  </td>
                  <td>Web Backend</td>
                  <td>Weekend</td>
                  <td><span class="badge badge-soft-success rounded-pill px-3 py-1">Active</span></td>
                  <td class="text-end">
                    <button class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Add Student Modal -->
  <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow rounded-4">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fw-bold" id="addStudentModalLabel">Add New Student</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="addStudentForm">
          <div class="modal-body">
            <div class="mb-3">
              <label for="studentName" class="form-label small fw-semibold">Full Name</label>
              <input type="text" class="form-control" id="studentName" placeholder="e.g. Chan Pisey" required />
            </div>
            <div class="mb-3">
              <label for="studentEmail" class="form-label small fw-semibold">Email Address</label>
              <input type="email" class="form-control" id="studentEmail" placeholder="name@ictcenter.edu" required />
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <label for="studentCourse" class="form-label small fw-semibold">Course</label>
                <select class="form-select" id="studentCourse" required>
                  <option value="Web Backend">Web Backend</option>
                  <option value="Python Programming">Python Programming</option>
                  <option value="Bootstrap & UI">Bootstrap &amp; UI</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="studentSchedule" class="form-label small fw-semibold">Schedule</label>
                <select class="form-select" id="studentSchedule" required>
                  <option value="Mon - Fri (Morning)">Mon - Fri (Morning)</option>
                  <option value="Mon - Fri (Evening)">Mon - Fri (Evening)</option>
                  <option value="Weekend">Weekend</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-brand">Save Student</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
