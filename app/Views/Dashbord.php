<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curator Dashboard - SoalKu</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .sidebar { width: 260px; min-width: 260px; border-right: 1px solid #e9ecef; background: #fff; z-index: 10; }
        .nav-link-custom { color: #6c757d; font-weight: 500; padding: 12px 24px; transition: all 0.2s; }
        .nav-link-custom:hover, .nav-link-custom.active { background-color: #f8f9fa; color: #0d6efd; }
        .nav-link-custom.active { background-color: #eff6ff; border-right: 4px solid #0d6efd; }
        .search-wrapper { position: relative; max-width: 600px; width: 100%; }
        .search-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #adb5bd; }
        .search-input { padding-left: 44px; border-radius: 12px; background: #f1f3f5; border: none; }
        .search-input:focus { background: #fff; box-shadow: 0 0 0 0.25rem rgba(13,110,253,.15); }
        .topbar { background: rgba(255,255,255,0.8); backdrop-filter: blur(10px); z-index: 5; border-bottom: 1px solid transparent; }
        .stat-card { border-radius: 20px; transition: transform 0.2s; border: 1px solid #f8f9fa; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.05); }
        .icon-box { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .q-card { border-radius: 20px; border: 1px solid #f8f9fa; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: 0.2s; }
        .q-card:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.05); }
        .model-health { background-color: #1e233f; color: white; border-radius: 20px; position: relative; overflow: hidden; }
        .progress-slim { height: 6px; background-color: rgba(255,255,255,0.1); }
        .btn-brand { background-color: #2563eb; color: white; }
        .btn-brand:hover { background-color: #1d4ed8; color: white; }
        .bg-purple-light { background-color: #f3e8ff; color: #7e22ce; }
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="d-flex vh-100 overflow-hidden">

    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column h-100 shadow-sm">
        <div class="d-flex align-items-center px-4" style="height: 90px;">
            <div class="bg-primary text-white rounded p-2 me-3 d-flex align-items-center justify-content-center shadow" style="width: 40px; height: 40px;">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
            </div>
            <div>
                <h4 class="mb-0 fw-bold" style="color: #212529; letter-spacing: -0.5px;">SoalKu</h4>
                <div class="text-secondary fw-bold" style="font-size: 10px; letter-spacing: 2px;">sss</div>
            </div>
        </div>

        <div class="flex-grow-1 overflow-auto py-2 custom-scrollbar">
            <nav class="nav flex-column">
                <a class="nav-link nav-link-custom active d-flex align-items-center mb-1" href="#">
                    <i class="fa-solid fa-border-all text-center" style="width: 24px;"></i>
                    <span class="ms-3">Dashboard</span>
                </a>
                <a class="nav-link nav-link-custom d-flex align-items-center mb-1" href="#">
                    <i class="fa-solid fa-wand-magic-sparkles text-center" style="width: 24px;"></i>
                    <span class="ms-3">Generate Soal</span>
                </a>
                <a class="nav-link nav-link-custom d-flex align-items-center mb-1" href="#">
                    <i class="fa-solid fa-database text-center" style="width: 24px;"></i>
                    <span class="ms-3">Bank Soal</span>
                </a>
                <a class="nav-link nav-link-custom d-flex align-items-center mb-1" href="#">
                    <i class="fa-solid fa-pen-to-square text-center" style="width: 24px;"></i>
                    <span class="ms-3">Edit Soal</span>
                </a>
                <a class="nav-link nav-link-custom d-flex align-items-center mb-1" href="#">
                    <i class="fa-solid fa-flask text-center" style="width: 24px;"></i>
                    <span class="ms-3">Exam Builder</span>
                </a>
                <a class="nav-link nav-link-custom d-flex align-items-center mb-1" href="#">
                    <i class="fa-solid fa-eye text-center" style="width: 24px;"></i>
                    <span class="ms-3">Exam Preview</span>
                </a>
                <div class="my-2"></div>
                <a class="nav-link nav-link-custom d-flex align-items-center mb-1" href="#">
                    <i class="fa-solid fa-shield-halved text-center" style="width: 24px;"></i>
                    <span class="ms-3">Admin Panel</span>
                </a>
            </nav>

            <div class="px-4 mt-5 pb-4">
                <button class="btn btn-brand w-100 rounded-3 py-2 fw-medium shadow-sm mb-4">
                    <i class="fa-solid fa-circle-plus me-2"></i>New Question
                </button>
                <div class="d-flex flex-column gap-2">
                    <a href="#" class="text-secondary text-decoration-none d-flex align-items-center p-2 rounded hover-bg-light">
                        <i class="fa-regular fa-circle-question" style="width: 24px;"></i>
                        <span class="ms-2 fw-medium small">Help Center</span>
                    </a>
                    <a href="#" class="text-secondary text-decoration-none d-flex align-items-center p-2 rounded hover-bg-light">
                        <i class="fa-solid fa-arrow-right-from-bracket" style="width: 24px;"></i>
                        <span class="ms-2 fw-medium small">Log Out</span>
                    </a>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-grow-1 d-flex flex-column bg-light overflow-hidden">
        
        <!-- Topbar -->
        <header class="topbar px-4 px-lg-5 py-3 d-flex align-items-center justify-content-between position-sticky top-0 w-100">
            <!-- Search -->
            <div class="search-wrapper flex-grow-1 me-4">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" class="form-control search-input py-2" placeholder="Search questions or exams...">
            </div>
            
            <!-- Actions -->
            <div class="d-flex align-items-center">
                <button class="btn btn-link text-secondary position-relative p-2">
                    <i class="fa-regular fa-bell fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" style="margin-top: 5px; margin-left: -5px;">
                        <span class="visually-hidden">New alerts</span>
                    </span>
                </button>
                <button class="btn btn-link text-secondary p-2 me-3">
                    <i class="fa-solid fa-gear fs-5"></i>
                </button>
                
                <div class="vr mx-2 bg-secondary" style="opacity: 0.2;"></div>
                
                <div class="d-flex align-items-center ms-3" style="cursor: pointer;">
                    <div class="text-end me-3 d-none d-sm-block">
                        <div class="fw-bold text-dark small" style="line-height:1.2;">Dr. Helena Vance</div>
                        <div class="text-muted fw-bold" style="font-size: 9px; letter-spacing: 1px;">SENIOR EDUCATOR</div>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Helena+Vance&background=1e3a8a&color=fff" alt="" class="rounded-circle border border-primary p-1" width="45" height="45">
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="flex-grow-1 overflow-auto p-4 p-lg-5 custom-scrollbar">
            
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <div class="text-primary fw-bold text-uppercase mb-1" style="font-size: 12px; letter-spacing: 2px;">Overview</div>
                    <h2 class="fw-bold text-dark mb-0 display-6" style="letter-spacing:-1px;">Curator Dashboard</h2>
                </div>
                <button class="btn py-2 px-4 text-white rounded-3 fw-medium shadow-sm" style="background-color: #5c4a8a;">
                    <i class="fa-solid fa-wand-magic-sparkles me-2"></i>Quick AI Generate
                </button>
            </div>

            <!-- Stats -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card stat-card bg-white h-100 p-4 border-0">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="icon-box" style="background-color: #eff6ff; color: #2563eb;">
                                <i class="fa-solid fa-clipboard-question"></i>
                            </div>
                            <span class="badge rounded-pill" style="background-color: #eff6ff; color: #2563eb; font-size: 11px;">+12% this week</span>
                        </div>
                        <h3 class="fw-bold mb-1 fs-1 text-dark">1,284</h3>
                        <p class="text-muted small fw-medium mb-0">Total Questions</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card bg-white h-100 p-4 border-0">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="icon-box bg-purple-light">
                                <i class="fa-solid fa-book-bookmark"></i>
                            </div>
                            <span class="badge rounded-pill bg-purple-light" style="font-size: 11px;">4 active zones</span>
                        </div>
                        <h3 class="fw-bold mb-1 fs-1 text-dark">18</h3>
                        <p class="text-muted small fw-medium mb-0">Number of Subjects</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card bg-white h-100 p-4 border-0">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="icon-box bg-light text-secondary">
                                <i class="fa-solid fa-box-archive"></i>
                            </div>
                            <span class="badge rounded-pill bg-light text-secondary" style="font-size: 11px;">88% completion</span>
                        </div>
                        <h3 class="fw-bold mb-1 fs-1 text-dark">42</h3>
                        <p class="text-muted small fw-medium mb-0">Exam Packages</p>
                    </div>
                </div>
            </div>

            <!-- Grid Content -->
            <div class="row g-5">
                
                <!-- Recent Questions -->
                <div class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-end mb-4">
                        <h4 class="fw-bold mb-0">Recent Generated Questions</h4>
                        <a href="#" class="text-primary fw-bold text-decoration-none small">View All Repository</a>
                    </div>
                    
                    <div class="d-flex flex-column gap-4">
                        <!-- Card 1 -->
                        <div class="card q-card bg-white p-4 border-0 pb-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-purple-light px-2 py-1"><i class="fa-solid fa-wand-magic-sparkles me-1" style="font-size:9px;"></i>AI SYNTHESIZED</span>
                                    <span class="text-muted" style="font-size:12px;">&bull; Biology</span>
                                </div>
                                <span class="text-muted" style="font-size:12px;">2 mins ago</span>
                            </div>
                            <p class="fw-medium text-dark mb-4">Identify the primary function of the Golgi apparatus in a eukaryotic cell and describe its relationship with the endoplasmic reticulum...</p>
                            <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-1" style="border-color:#f1f5f9!important;">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=U+O&background=random" class="rounded-circle border border-2 border-white" width="28" height="28" alt="" style="margin-right:-8px; position:relative; z-index:2;">
                                    <div class="rounded-circle border border-2 border-white bg-light text-secondary d-flex align-items-center justify-content-center" style="width:28px; height:28px; font-size:10px; font-weight:bold; position:relative; z-index:1;">+3</div>
                                </div>
                                <div class="d-flex gap-3">
                                    <button class="btn btn-sm btn-link text-muted text-decoration-none p-0 hover-primary"><i class="fa-solid fa-pen-fancy me-1"></i>Refine</button>
                                    <button class="btn btn-sm btn-link text-muted text-decoration-none p-0 text-danger-hover"><i class="fa-regular fa-trash-can me-1"></i>Dismiss</button>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="card q-card bg-white p-4 border-0 pb-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge px-2 py-1" style="background-color: #dbeafe; color: #1e40af;">HUMAN CURATED</span>
                                    <span class="text-muted" style="font-size:12px;">&bull; World History</span>
                                </div>
                                <span class="text-muted" style="font-size:12px;">1 hour ago</span>
                            </div>
                            <p class="fw-medium text-dark mb-4">Analyze the socio-economic impacts of the Industrial Revolution on the labor class in 19th-century Britain, focusing on urbanization and legislation...</p>
                            <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-1" style="border-color:#f1f5f9!important;">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=H+V&background=random" class="rounded-circle" width="28" height="28" alt="">
                                </div>
                                <div class="d-flex gap-3">
                                    <button class="btn btn-sm btn-link text-muted text-decoration-none p-0"><i class="fa-solid fa-pen-fancy me-1"></i>Refine</button>
                                    <button class="btn btn-sm btn-link text-muted text-decoration-none p-0 text-danger-hover"><i class="fa-regular fa-trash-can me-1"></i>Dismiss</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side Panels -->
                <div class="col-lg-4 d-flex flex-column gap-4 pt-1">
                    
                    <!-- Model Health -->
                    <div class="card model-health p-4 border-0 shadow">
                        <div class="position-absolute rounded-circle" style="width: 150px; height: 150px; background: rgba(59,130,246,0.2); filter: blur(30px); top: -50px; right: -50px;"></div>
                        <div class="position-absolute rounded-circle" style="width: 150px; height: 150px; background: rgba(168,85,247,0.2); filter: blur(30px); bottom: -50px; left: -50px;"></div>
                        
                        <h5 class="fw-bold mb-2 position-relative" style="z-index:2;">Model Health</h5>
                        <p class="small text-white-50 mb-4 position-relative" style="z-index:2; line-height: 1.6;">Your personal AI curator is operating at peak performance. All engines ready for bulk generation.</p>
                        
                        <div class="position-relative" style="z-index:2;">
                            <div class="d-flex justify-content-between text-white mb-2" style="font-size:12px; font-weight:600;">
                                <span>Creativity Bias</span><span>74%</span>
                            </div>
                            <div class="progress progress-slim mb-3 overflow-visible">
                                <div class="progress-bar rounded-pill" role="progressbar" style="width: 74%; background-color:#3b82f6;"></div>
                            </div>
                            
                            <div class="d-flex justify-content-between text-white mb-2 mt-2" style="font-size:12px; font-weight:600;">
                                <span>Academic Rigor</span><span>92%</span>
                            </div>
                            <div class="progress progress-slim overflow-visible">
                                <div class="progress-bar rounded-pill" role="progressbar" style="width: 92%; background-color:#a855f7; box-shadow: 0 0 10px #a855f7;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Subject Density -->
                    <div class="card bg-light border p-4 rounded-4" style="border-radius:20px!important;">
                        <div class="fw-bold text-muted text-uppercase mb-4" style="font-size: 11px; letter-spacing:1px;">Subject Density</div>
                        
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-start">
                                <div class="rounded-pill bg-primary mt-1 me-3" style="width: 4px; height: 35px;"></div>
                                <div>
                                    <div class="text-uppercase fw-bold text-secondary" style="font-size: 10px; letter-spacing: 1px;">Natural Science</div>
                                    <div class="fw-bold text-dark fs-5" style="line-height:1.2;">428 Questions</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <div class="rounded-pill mt-1 me-3" style="width: 4px; height: 35px; background-color: #7c3aed;"></div>
                                <div>
                                    <div class="text-uppercase fw-bold text-secondary" style="font-size: 10px; letter-spacing: 1px;">Social Studies</div>
                                    <div class="fw-bold text-dark fs-5" style="line-height:1.2;">312 Questions</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <div class="rounded-pill bg-secondary mt-1 me-3" style="width: 4px; height: 35px;"></div>
                                <div>
                                    <div class="text-uppercase fw-bold text-secondary" style="font-size: 10px; letter-spacing: 1px;">Mathematics</div>
                                    <div class="fw-bold text-dark fs-5" style="line-height:1.2;">544 Questions</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Token Quota -->
                    <div class="card bg-white border border-warning-subtle p-4 bg-opacity-75" style="border-radius:20px;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa-solid fa-bolt text-warning fs-5"></i>
                            <h6 class="fw-bold mb-0">Token Quota</h6>
                        </div>
                        <p class="text-muted small fw-medium mb-3">You have 2,450 generations remaining this billing cycle.</p>
                        <button class="btn btn-dark w-100 rounded-3 py-2 fw-medium">Upgrade Plan</button>
                    </div>

                </div>
            </div>
            
        </main>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
